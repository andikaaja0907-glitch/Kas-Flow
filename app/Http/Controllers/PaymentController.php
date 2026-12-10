<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Tagihan;
use App\Models\Transaksi;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    // Konfigurasi Midtrans
    private function midtransConfig()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
    }

    // Membuat pembayaran Midtrans
    public function pay($id)
    {
        // Anggota hanya boleh membayar tagihannya sendiri
        $tagihan = Tagihan::with('anggota')
            ->where('id', $id)
            ->where('anggota_id', auth()->user()->anggota_id)
            ->firstOrFail();

        if ($tagihan->status === 'Lunas') {
            return redirect()->route('tagihan.index')
                ->with('error', 'Tagihan ini sudah lunas.');
        }

        // Cek transaksi sebelumnya
        if ($tagihan->midtrans_order_id) {
            $transaksiLama = Transaksi::where(
                'order_id',
                $tagihan->midtrans_order_id
            )->first();

            if ($transaksiLama && in_array(
                $transaksiLama->status,
                ['Pending', 'Lunas']
            )) {
                return redirect()->route(
                    'pembayaran.create',
                    $tagihan->id
                )->with(
                    'info',
                    'Transaksi sudah dibuat. Silakan lanjutkan proses upload bukti pembayaran.'
                );
            }
        }

        $this->midtransConfig();

        $orderId = 'KAS-' . $tagihan->id . '-' . Str::upper(Str::random(8));

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round($tagihan->nominal),
            ],
            'customer_details' => [
                'first_name' => $tagihan->anggota->nama,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $tagihan->midtrans_order_id = $orderId;
            $tagihan->save();

            return view('payment.checkout', compact(
                'tagihan',
                'snapToken'
            ));

        } catch (\Exception $e) {
            return redirect()->route('tagihan.index')
                ->with(
                    'error',
                    'Gagal membuat pembayaran: ' . $e->getMessage()
                );
        }
    }

    // Menerima notifikasi pembayaran dari Midtrans
    public function notification(Request $request)
    {
        $notification = $request->all();

        $orderId = $notification['order_id'] ?? '';
        $statusCode = $notification['status_code'] ?? '';
        $grossAmount = $notification['gross_amount'] ?? '';
        $signatureKey = $notification['signature_key'] ?? '';

        $secretKey = config('services.midtrans.signature_key');

        // Validasi kelengkapan notifikasi
        if (
            !$orderId ||
            !$statusCode ||
            !$grossAmount ||
            !$signatureKey ||
            !$secretKey
        ) {
            return response()->json([
                'message' => 'Data notifikasi tidak lengkap'
            ], 400);
        }

        // Verifikasi signature dari Midtrans
        $expectedSignature = hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . $secretKey
        );

        if (!hash_equals($expectedSignature, $signatureKey)) {
            return response()->json([
                'message' => 'Signature tidak valid'
            ], 403);
        }

        // Cari tagihan berdasarkan order ID
        $tagihan = Tagihan::where(
            'midtrans_order_id',
            $orderId
        )->first();

        if (!$tagihan) {
            return response()->json([
                'message' => 'Tagihan tidak ditemukan'
            ], 404);
        }

        // Validasi nominal pembayaran
        $nominalMidtrans = (int) round((float) $grossAmount);
        $nominalTagihan = (int) round((float) $tagihan->nominal);

        if ($nominalMidtrans !== $nominalTagihan) {
            return response()->json([
                'message' => 'Nominal pembayaran tidak sesuai'
            ], 400);
        }

        $transactionStatus = $notification['transaction_status'] ?? '';
        $fraudStatus = $notification['fraud_status'] ?? '';

        // Menentukan status transaksi
        if (
            $transactionStatus === 'settlement' ||
            (
                $transactionStatus === 'capture' &&
                $fraudStatus === 'accept'
            )
        ) {
            $statusTransaksi = 'Lunas';

        } elseif ($transactionStatus === 'pending') {
            $statusTransaksi = 'Pending';

        } elseif ($transactionStatus === 'expire') {
            $statusTransaksi = 'Kedaluwarsa';

        } elseif (in_array($transactionStatus, ['cancel', 'deny'])) {
            $statusTransaksi = 'Gagal';

        } else {
            $statusTransaksi = 'Pending';
        }

        // Simpan riwayat transaksi Midtrans
        Transaksi::updateOrCreate(
            ['order_id' => $orderId],
            [
                'tagihan_id' => $tagihan->id,
                'transaction_id' => $notification['transaction_id'] ?? null,
                'metode_pembayaran' => $notification['payment_type'] ?? null,
                'nominal' => $nominalMidtrans,
                'status' => $statusTransaksi,
                'tanggal_pembayaran' => $statusTransaksi === 'Lunas'
                    ? now()
                    : null,
            ]
        );

        // Tagihan belum langsung Lunas.
        // Admin tetap harus memeriksa bukti pembayaran.
        if ($tagihan->status !== 'Lunas') {
            if (in_array($statusTransaksi, ['Pending', 'Lunas'])) {
                $tagihan->status = 'Menunggu Verifikasi';
            } else {
                $tagihan->status = 'Belum Bayar';
            }

            $tagihan->save();
        }

        return response()->json([
            'message' => 'Notifikasi berhasil diproses'
        ], 200);
    }
}

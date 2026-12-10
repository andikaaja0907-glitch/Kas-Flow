<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Transaksi;

class PembayaranController extends Controller
{
    // Menampilkan form upload bukti pembayaran
    public function create($id)
    {
        $tagihan = Tagihan::with('anggota')
            ->where('id', $id)
            ->where('anggota_id', auth()->user()->anggota_id)
            ->firstOrFail();

        if ($tagihan->status === 'Lunas') {
            return redirect()->route('tagihan.index')
                ->with('error', 'Tagihan ini sudah lunas.');
        }

        // Cari transaksi Midtrans milik tagihan ini
        $transaksi = Transaksi::where(
            'order_id',
            $tagihan->midtrans_order_id
        )->where('tagihan_id', $tagihan->id)
            ->first();

        // Pastikan pembayaran sudah berhasil di Midtrans
        if (!$transaksi || $transaksi->status !== 'Lunas') {
            return redirect()->route('tagihan.index')
                ->with(
                    'error',
                    'Pembayaran Midtrans belum berhasil. Silakan selesaikan pembayaran terlebih dahulu.'
                );
        }

        // Cegah upload berulang saat masih menunggu verifikasi
        $pembayaranPending = Pembayaran::where('tagihan_id', $tagihan->id)
            ->where('status', 'Menunggu Verifikasi')
            ->exists();

        if ($pembayaranPending) {
            return redirect()->route('tagihan.index')
                ->with(
                    'info',
                    'Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi Admin.'
                );
        }

        return view('payment.upload', compact(
            'tagihan',
            'transaksi'
        ));
    }

    // Menyimpan screenshot pembayaran
    public function store(Request $request, $id)
    {
        $tagihan = Tagihan::where('id', $id)
            ->where('anggota_id', auth()->user()->anggota_id)
            ->firstOrFail();

        if ($tagihan->status === 'Lunas') {
            return redirect()->route('tagihan.index')
                ->with('error', 'Tagihan ini sudah lunas.');
        }

        // Pastikan transaksi Midtrans benar-benar berhasil
        $transaksi = Transaksi::where(
            'order_id',
            $tagihan->midtrans_order_id
        )->where('tagihan_id', $tagihan->id)
            ->first();

        if (!$transaksi || $transaksi->status !== 'Lunas') {
            return redirect()->route('tagihan.index')
                ->with(
                    'error',
                    'Screenshot hanya dapat diunggah setelah pembayaran berhasil di Midtrans.'
                );
        }

        // Cegah pengiriman bukti berulang
        $pembayaranPending = Pembayaran::where('tagihan_id', $tagihan->id)
            ->where('status', 'Menunggu Verifikasi')
            ->exists();

        if ($pembayaranPending) {
            return redirect()->route('tagihan.index')
                ->with(
                    'info',
                    'Bukti pembayaran sudah menunggu verifikasi Admin.'
                );
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Simpan screenshot
        $bukti = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        // Simpan metode berdasarkan transaksi Midtrans
        Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'metode_pembayaran' => $transaksi->metode_pembayaran,
            'bukti_pembayaran' => $bukti,
            'status' => 'Menunggu Verifikasi',
            'tanggal_pembayaran' => now()
        ]);

        $tagihan->status = 'Menunggu Verifikasi';
        $tagihan->save();

        return redirect()->route('tagihan.index')
            ->with(
                'success',
                'Screenshot pembayaran berhasil dikirim. Silakan tunggu verifikasi Admin.'
            );
    }

    // Daftar pembayaran untuk Admin
    public function index()
    {
        $pembayarans = Pembayaran::with('tagihan.anggota')
            ->latest()
            ->get();

        return view('pembayaran.index', compact('pembayarans'));
    }

    // Admin menyetujui pembayaran
    public function approve($id)
    {
        $pembayaran = Pembayaran::with('tagihan')
            ->findOrFail($id);

        if ($pembayaran->status !== 'Menunggu Verifikasi') {
            return back()->with(
                'error',
                'Pembayaran ini sudah diproses.'
            );
        }

        $tagihan = $pembayaran->tagihan;

        // Periksa kembali transaksi Midtrans
        $transaksi = Transaksi::where(
            'order_id',
            $tagihan->midtrans_order_id
        )->where('tagihan_id', $tagihan->id)
            ->first();

        if (!$transaksi || $transaksi->status !== 'Lunas') {
            return back()->with(
                'error',
                'Pembayaran belum dikonfirmasi berhasil oleh Midtrans.'
            );
        }

        // Validasi nominal transaksi
        if (
            (int) round($transaksi->nominal) !==
            (int) round($tagihan->nominal)
        ) {
            return back()->with(
                'error',
                'Nominal transaksi tidak sesuai dengan tagihan.'
            );
        }

        $pembayaran->status = 'Disetujui';
        $pembayaran->tanggal_verifikasi = now();
        $pembayaran->save();

        $tagihan->status = 'Lunas';
        $tagihan->save();

        return back()->with(
            'success',
            'Pembayaran berhasil disetujui. Tagihan sekarang berstatus Lunas.'
        );
    }

    // Admin menolak bukti pembayaran
    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000'
        ]);

        $pembayaran = Pembayaran::with('tagihan')
            ->findOrFail($id);

        if ($pembayaran->status !== 'Menunggu Verifikasi') {
            return back()->with(
                'error',
                'Pembayaran ini sudah diproses.'
            );
        }

        $pembayaran->status = 'Ditolak';
        $pembayaran->catatan_admin = $request->catatan_admin;
        $pembayaran->tanggal_verifikasi = now();
        $pembayaran->save();

        // Transaksi Midtrans tetap Lunas.
        // Anggota boleh mengirim ulang screenshot.
        $pembayaran->tagihan->status = 'Menunggu Verifikasi';
        $pembayaran->tagihan->save();

        return back()->with(
            'success',
            'Bukti pembayaran ditolak. Anggota dapat mengunggah screenshot kembali.'
        );
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade as PDF;

class LaporanController extends Controller
{
    // Mengambil transaksi sesuai hak akses pengguna
    private function getDataLaporan($bulan, $tahun)
    {
        $query = Transaksi::with('tagihan.anggota')
            ->where('status', 'Lunas')
            ->whereMonth('tanggal_pembayaran', $bulan)
            ->whereYear('tanggal_pembayaran', $tahun);

        // Anggota hanya melihat pemasukan dari tagihannya sendiri
        if (auth()->user()->role == 'anggota') {
            $query->whereHas('tagihan', function ($q) {
                $q->where(
                    'anggota_id',
                    auth()->user()->anggota_id
                );
            });
        }

        return $query->latest('tanggal_pembayaran')->get();
    }

    // Menampilkan laporan
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $transaksis = $this->getDataLaporan($bulan, $tahun);

        $totalPemasukan = $transaksis->sum('nominal');
        $jumlahTransaksi = $transaksis->count();

        return view('laporan.index', compact(
            'transaksis',
            'bulan',
            'tahun',
            'totalPemasukan',
            'jumlahTransaksi'
        ));
    }

    // Download laporan PDF
    public function pdf(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $transaksis = $this->getDataLaporan($bulan, $tahun);

        $totalPemasukan = $transaksis->sum('nominal');
        $jumlahTransaksi = $transaksis->count();

        $pdf = PDF::loadView('laporan.pdf', compact(
            'transaksis',
            'bulan',
            'tahun',
            'totalPemasukan',
            'jumlahTransaksi'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download(
            'Laporan-KasFlow-' . $bulan . '-' . $tahun . '.pdf'
        );
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    // Menampilkan transaksi sesuai hak akses pengguna
    public function index()
    {
        $query = Transaksi::with('tagihan.anggota')
            ->latest();

        // Anggota hanya melihat transaksi miliknya sendiri
        if (auth()->user()->role == 'anggota') {
            $query->whereHas('tagihan', function ($q) {
                $q->where(
                    'anggota_id',
                    auth()->user()->anggota_id
                );
            });
        }

        // Admin melihat seluruh transaksi
        $transaksis = $query->get();

        return view('transaksi.index', compact('transaksis'));
    }
}

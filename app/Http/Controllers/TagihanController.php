<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tagihan;
use App\Models\Anggota;

class TagihanController extends Controller
{
    // Menampilkan tagihan sesuai hak akses pengguna
    public function index()
    {
        $query = Tagihan::with('anggota')->latest();

        // Anggota hanya melihat tagihan miliknya sendiri
        if (auth()->user()->role == 'anggota') {
            $query->where('anggota_id', auth()->user()->anggota_id);
        }

        // Admin melihat seluruh tagihan
        $tagihans = $query->get();

        return view('tagihan.index', compact('tagihans'));
    }

    // Menampilkan form tambah tagihan
    public function create()
    {
        $anggotas = Anggota::where('status', 'Aktif')->get();

        return view('tagihan.create', compact('anggotas'));
    }

    // Menyimpan tagihan
    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'nama_tagihan' => 'required|max:255',
            'nominal' => 'required|numeric|min:0',
            'bulan' => 'required',
            'tahun' => 'required|digits:4',
            'tanggal_jatuh_tempo' => 'nullable|date'
        ]);

        Tagihan::create($request->all());

        return redirect()->route('tagihan.index')
            ->with('success', 'Tagihan berhasil ditambahkan!');
    }

    // Menampilkan form edit tagihan
    public function edit($id)
    {
        $tagihan = Tagihan::findOrFail($id);
        $anggotas = Anggota::where('status', 'Aktif')->get();

        return view('tagihan.edit', compact('tagihan', 'anggotas'));
    }

    // Memperbarui data tagihan
    public function update(Request $request, $id)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'nama_tagihan' => 'required|max:255',
            'nominal' => 'required|numeric|min:0',
            'bulan' => 'required',
            'tahun' => 'required|digits:4',
            'tanggal_jatuh_tempo' => 'nullable|date',
            'status' => 'required|in:Belum Bayar,Menunggu Verifikasi,Lunas'
        ]);

        $tagihan = Tagihan::findOrFail($id);
        $tagihan->update($request->all());

        return redirect()->route('tagihan.index')
            ->with('success', 'Tagihan berhasil diperbarui!');
    }

    // Menghapus tagihan
    public function destroy($id)
    {
        $tagihan = Tagihan::findOrFail($id);
        $tagihan->delete();

        return redirect()->route('tagihan.index')
            ->with('success', 'Tagihan berhasil dihapus!');
    }
}

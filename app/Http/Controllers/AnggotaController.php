<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    // Menampilkan seluruh anggota
    public function index()
    {
        $anggotas = Anggota::latest()->get();

        return view('anggota.index', compact('anggotas'));
    }

    // Menampilkan halaman tambah anggota
    public function create()
    {
        return view('anggota.create');
    }

    // Menyimpan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'no_hp' => 'nullable|max:20',
            'alamat' => 'nullable',
            'status' => 'required'
        ]);

        Anggota::create($request->all());

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan!');
    }

    // Menampilkan halaman edit
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);

        return view('anggota.edit', compact('anggota'));
    }

    // Memperbarui data anggota
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'no_hp' => 'nullable|max:20',
            'alamat' => 'nullable',
            'status' => 'required'
        ]);

        $anggota = Anggota::findOrFail($id);
        $anggota->update($request->all());

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    // Menghapus anggota
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus!');
    }
}

@extends('layouts.app')

@section('title', 'Tambah Pengeluaran - KasFlow')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Tambah Pengeluaran</h3>
    <p class="text-secondary mb-0">
        Masukkan informasi pengeluaran kas.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('pengeluaran.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nama Pengeluaran
                </label>

                <input type="text"
                       name="nama_pengeluaran"
                       class="form-control @error('nama_pengeluaran') is-invalid @enderror"
                       value="{{ old('nama_pengeluaran') }}"
                       placeholder="Contoh: Pembelian ATK"
                       required>

                @error('nama_pengeluaran')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nominal Pengeluaran (Rp)
                </label>

                <input type="number"
                       name="nominal"
                       class="form-control @error('nominal') is-invalid @enderror"
                       value="{{ old('nominal') }}"
                       placeholder="Contoh: 150000"
                       min="1"
                       required>

                @error('nominal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Tanggal Pengeluaran
                </label>

                <input type="date"
                       name="tanggal"
                       class="form-control @error('tanggal') is-invalid @enderror"
                       value="{{ old('tanggal', date('Y-m-d')) }}"
                       required>

                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Keterangan
                </label>

                <textarea name="keterangan"
                          class="form-control @error('keterangan') is-invalid @enderror"
                          rows="4"
                          placeholder="Tambahkan keterangan pengeluaran...">{{ old('keterangan') }}</textarea>

                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Pengeluaran
                </button>

                <a href="{{ route('pengeluaran.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection

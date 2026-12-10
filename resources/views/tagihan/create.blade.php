
@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3>Tambah Tagihan</h3>
    <p class="text-muted">Buat tagihan baru untuk anggota.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('tagihan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Anggota</label>
                <select name="anggota_id" class="form-select" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($anggotas as $anggota)
                        <option value="{{ $anggota->id }}"
                            {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nama }}
                        </option>
                    @endforeach
                </select>
                @error('anggota_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Tagihan</label>
                <input type="text" name="nama_tagihan" class="form-control"
                       value="{{ old('nama_tagihan') }}"
                       placeholder="Contoh: Iuran Kas Bulanan" required>
                @error('nama_tagihan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nominal (Rp)</label>
                <input type="number" name="nominal" class="form-control"
                       value="{{ old('nominal') }}" min="0" required>
                @error('nominal')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select" required>
                        <option value="">-- Pilih Bulan --</option>
                        @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                            <option value="{{ $bulan }}" {{ old('bulan') == $bulan ? 'selected' : '' }}>
                                {{ $bulan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" class="form-control"
                           value="{{ old('tahun', date('Y')) }}"
                           min="2020" max="2099" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Jatuh Tempo</label>
                <input type="date" name="tanggal_jatuh_tempo" class="form-control"
                       value="{{ old('tanggal_jatuh_tempo') }}">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Tagihan</button>
            <a href="{{ route('tagihan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection

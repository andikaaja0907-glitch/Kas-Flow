
@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3>Edit Tagihan</h3>
    <p class="text-muted">Perbarui informasi tagihan anggota.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('tagihan.update', $tagihan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Pilih Anggota</label>
                <select name="anggota_id" class="form-select" required>
                    @foreach($anggotas as $anggota)
                        <option value="{{ $anggota->id }}"
                            {{ old('anggota_id', $tagihan->anggota_id) == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Tagihan</label>
                <input type="text" name="nama_tagihan" class="form-control"
                    value="{{ old('nama_tagihan', $tagihan->nama_tagihan) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nominal (Rp)</label>
                <input type="number" name="nominal" class="form-control"
                    value="{{ old('nominal', $tagihan->nominal) }}" min="0" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select" required>
                        @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                            <option value="{{ $bulan }}"
                                {{ old('bulan', $tagihan->bulan) == $bulan ? 'selected' : '' }}>
                                {{ $bulan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" class="form-control"
                        value="{{ old('tahun', $tagihan->tahun) }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Jatuh Tempo</label>
                <input type="date" name="tanggal_jatuh_tempo" class="form-control"
                    value="{{ old('tanggal_jatuh_tempo', $tagihan->tanggal_jatuh_tempo) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status Pembayaran</label>
                <select name="status" class="form-select" required>
                    @foreach(['Belum Bayar', 'Menunggu Verifikasi', 'Lunas'] as $status)
                        <option value="{{ $status }}"
                            {{ old('status', $tagihan->status) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('tagihan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection

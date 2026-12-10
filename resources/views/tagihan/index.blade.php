
@extends('layouts.app')

@section('title', 'Data Tagihan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>Data Tagihan</h3>
        <p class="text-muted">
            @if(auth()->user()->role == 'admin')
                Kelola tagihan iuran anggota.
            @else
                Lihat tagihan iuran milik Anda.
            @endif
        </p>
    </div>

    @if(auth()->user()->role == 'admin')
        <a href="{{ route('tagihan.create') }}" class="btn btn-primary">
            + Tambah Tagihan
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Anggota</th>
                        <th>Nama Tagihan</th>
                        <th>Nominal</th>
                        <th>Periode</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tagihans as $tagihan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $tagihan->anggota->nama }}</td>

                            <td>{{ $tagihan->nama_tagihan }}</td>

                            <td>
                                Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $tagihan->bulan }} {{ $tagihan->tahun }}
                            </td>

                            <td>
                                {{ $tagihan->tanggal_jatuh_tempo ?? '-' }}
                            </td>

                            <td>
                                @if($tagihan->status == 'Lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($tagihan->status == 'Menunggu Verifikasi')
                                    <span class="badge bg-warning text-dark">
                                        Menunggu Verifikasi
                                    </span>
                                @else
                                    <span class="badge bg-danger">Belum Bayar</span>
                                @endif
                            </td>

                            <td>
                                @if(auth()->user()->role == 'admin')

                                    <a href="{{ route('tagihan.edit', $tagihan->id) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('tagihan.destroy', $tagihan->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus tagihan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm mb-1">
                                            Hapus
                                        </button>
                                    </form>

                                @elseif(auth()->user()->role == 'anggota')

                                    @if($tagihan->status != 'Lunas')
                                        <a href="{{ route('tagihan.bayar', $tagihan->id) }}"
                                           class="btn btn-success btn-sm mb-1">
                                            Bayar
                                        </a>
                                    @else
                                        <span class="text-success">Selesai</span>
                                    @endif

                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data tagihan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

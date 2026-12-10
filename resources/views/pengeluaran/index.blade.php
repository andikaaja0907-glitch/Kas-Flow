
@extends('layouts.app')

@section('title', 'Data Pengeluaran - KasFlow')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Pengeluaran</h3>
        <p class="text-secondary mb-0">
            Kelola dan pantau pengeluaran kas organisasi.
        </p>
    </div>

    @if(auth()->user()->role == 'admin')
        <a href="{{ route('pengeluaran.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Pengeluaran
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Pengeluaran</h5>
            <span class="badge bg-primary-subtle text-primary">
                Total: {{ $pengeluarans->count() }} Data
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Pengeluaran</th>
                        <th>Keterangan</th>
                        <th>Nominal</th>

                        @if(auth()->user()->role == 'admin')
                            <th class="text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($pengeluarans as $index => $pengeluaran)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d/m/Y') }}
                            </td>

                            <td class="fw-semibold">
                                {{ $pengeluaran->nama_pengeluaran }}
                            </td>

                            <td>
                                {{ $pengeluaran->keterangan ?? '-' }}
                            </td>

                            <td class="text-danger fw-semibold">
                                Rp {{ number_format($pengeluaran->nominal, 0, ',', '.') }}
                            </td>

                            @if(auth()->user()->role == 'admin')
                                <td class="text-center">
                                    <a href="{{ route('pengeluaran.edit', $pengeluaran->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('pengeluaran.destroy', $pengeluaran->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role == 'admin' ? 6 : 5 }}"
                                class="text-center text-secondary py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data pengeluaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection

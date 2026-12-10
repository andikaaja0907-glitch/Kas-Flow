
@extends('layouts.app')

@section('title', 'Dashboard - KasFlow')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Dashboard</h3>
        <p class="text-secondary mb-0">
            Selamat datang di sistem pengelolaan kas.
        </p>
    </div>

    <span class="badge bg-success-subtle text-success p-2">
        {{ auth()->user()->role == 'admin' ? 'Administrator' : 'Anggota' }}
    </span>
</div>

<div class="row g-4">

    {{-- Total Saldo --}}
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <p class="text-secondary mb-2">Total Saldo Kas</p>
            <h4 class="fw-bold">
                Rp {{ number_format($totalSaldo, 0, ',', '.') }}
            </h4>
            <small class="text-secondary">Saldo saat ini</small>
        </div>
    </div>

    {{-- Total Pemasukan --}}
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <p class="text-secondary mb-2">Total Pemasukan</p>
            <h4 class="fw-bold text-success">
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </h4>
            <small class="text-secondary">Akumulasi pemasukan</small>
        </div>
    </div>

    {{-- Total Pengeluaran --}}
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <p class="text-secondary mb-2">Total Pengeluaran</p>
            <h4 class="fw-bold text-danger">
                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </h4>
            <small class="text-secondary">Akumulasi pengeluaran</small>
        </div>
    </div>

    {{-- Total Anggota --}}
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <p class="text-secondary mb-2">Total Anggota</p>
            <h4 class="fw-bold">
                {{ number_format($totalAnggota, 0, ',', '.') }}
            </h4>
            <small class="text-secondary">Anggota terdaftar</small>
        </div>
    </div>

</div>

{{-- Pengeluaran Terbaru --}}
<div class="card border-0 shadow-sm mt-4 p-4">
    <h5 class="fw-bold mb-3">Pengeluaran Terbaru</h5>

    @if($pengeluaranTerbaru->count() > 0)

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Pengeluaran</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th class="text-end">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengeluaranTerbaru as $pengeluaran)
                        <tr>
                            <td>{{ $pengeluaran->nama_pengeluaran }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d-m-Y') }}
                            </td>
                            <td>{{ $pengeluaran->keterangan ?? '-' }}</td>
                            <td class="text-end text-danger fw-semibold">
                                Rp {{ number_format($pengeluaran->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <p class="text-secondary mb-0">
            Belum ada pengeluaran yang tercatat.
        </p>
    @endif
</div>

@endsection

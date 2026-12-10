
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Riwayat Transaksi</h3>
            <p class="text-muted mb-0">
                Daftar seluruh pembayaran tagihan anggota.
            </p>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Transaksi</p>
                    <h4 class="fw-bold">{{ $transaksis->count() }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Transaksi Lunas</p>
                    <h4 class="fw-bold text-success">
                        {{ $transaksis->where('status', 'Lunas')->count() }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pembayaran Lunas</p>
                    <h4 class="fw-bold text-primary">
                        Rp {{ number_format($transaksis->where('status', 'Lunas')->sum('nominal'), 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel transaksi --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Data Transaksi</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Order ID</th>
                            <th>Nama Anggota</th>
                            <th>Nama Tagihan</th>
                            <th>Nominal</th>
                            <th>Metode Pembayaran</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transaksis as $transaksi)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <small>{{ $transaksi->order_id }}</small>
                            </td>

                            <td>
                                {{ $transaksi->tagihan->anggota->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $transaksi->tagihan->nama_tagihan ?? '-' }}
                            </td>

                            <td class="fw-semibold">
                                Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ strtoupper(str_replace('_', ' ', $transaksi->metode_pembayaran ?? '-')) }}
                            </td>

                            <td>
                                {{ $transaksi->tanggal_pembayaran
                                    ? \Carbon\Carbon::parse($transaksi->tanggal_pembayaran)->format('d-m-Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                @if($transaksi->status == 'Lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($transaksi->status == 'Pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($transaksi->status == 'Kedaluwarsa')
                                    <span class="badge bg-secondary">Kedaluwarsa</span>
                                @else
                                    <span class="badge bg-danger">Gagal</span>
                                @endif
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data transaksi.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection

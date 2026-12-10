
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Laporan Keuangan</h3>
        <p class="text-muted mb-0">
            Laporan pemasukan pembayaran tagihan anggota.
        </p>
    </div>

    {{-- Filter laporan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('laporan.index') }}" method="GET">
                <div class="row align-items-end">

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Bulan</label>

                        <select name="bulan" class="form-select">
                            @foreach(range(1, 12) as $b)
                                <option value="{{ sprintf('%02d', $b) }}"
                                    {{ $bulan == sprintf('%02d', $b) ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Tahun</label>

                        <select name="tahun" class="form-select">
                            @for($t = date('Y'); $t >= date('Y') - 5; $t--)
                                <option value="{{ $t }}"
                                    {{ $tahun == $t ? 'selected' : '' }}>
                                    {{ $t }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Tampilkan Laporan
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Ringkasan laporan --}}
    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pemasukan</p>

                    <h3 class="fw-bold text-success">
                        Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Jumlah Transaksi Lunas</p>

                    <h3 class="fw-bold text-primary">
                        {{ $jumlahTransaksi }} Transaksi
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel laporan --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h5 class="fw-bold mb-1">Rincian Pembayaran</h5>
                    <small class="text-muted">
                        Periode:
                        {{ \Carbon\Carbon::create()->month((int) $bulan)->translatedFormat('F') }}
                        {{ $tahun }}
                    </small>
                </div>

                {{-- Tombol cetak dan download PDF --}}
                <div class="d-flex gap-2">

                    <button onclick="window.print()" class="btn btn-outline-primary">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>

                    <a href="{{ route('laporan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                       class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> Download PDF
                    </a>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Order ID</th>
                            <th>Nama Anggota</th>
                            <th>Nama Tagihan</th>
                            <th>Metode Pembayaran</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transaksis as $transaksi)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($transaksi->tanggal_pembayaran)->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                <small>{{ $transaksi->order_id }}</small>
                            </td>

                            <td>
                                {{ $transaksi->tagihan->anggota->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $transaksi->tagihan->nama_tagihan ?? '-' }}
                            </td>

                            <td>
                                {{ strtoupper(str_replace('_', ' ', $transaksi->metode_pembayaran ?? '-')) }}
                            </td>

                            <td class="fw-semibold text-success">
                                Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada transaksi lunas pada periode ini.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                    @if($transaksis->count() > 0)
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="6" class="text-end">Total Pemasukan</th>
                            <th class="text-success">
                                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                    @endif

                </table>

            </div>

        </div>

    </div>

</div>

{{-- Pengaturan cetak --}}
<style>
    @media print {
        body * {
            visibility: hidden;
        }

        .container-fluid,
        .container-fluid * {
            visibility: visible;
        }

        .container-fluid {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        form,
        button,
        .sidebar {
            display: none !important;
        }

        .card {
            box-shadow: none !important;
            border: none !important;
        }
    }
</style>

@endsection

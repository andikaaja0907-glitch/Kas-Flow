
@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h3>Verifikasi Pembayaran</h3>
    <p class="text-muted">Periksa bukti pembayaran yang dikirim oleh anggota.</p>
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
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Anggota</th>
                        <th>Nama Tagihan</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Bukti Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pembayarans as $pembayaran)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $pembayaran->tagihan->anggota->nama }}
                            </td>

                            <td>
                                {{ $pembayaran->tagihan->nama_tagihan }}
                            </td>

                            <td>
                                Rp {{ number_format($pembayaran->tagihan->nominal, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $pembayaran->metode_pembayaran }}
                            </td>

                            <td>
                                <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                   target="_blank"
                                   class="btn btn-info btn-sm">
                                    Lihat Bukti
                                </a>
                            </td>

                            <td>
                                @if($pembayaran->status == 'Menunggu Verifikasi')
                                    <span class="badge bg-warning text-dark">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($pembayaran->status == 'Disetujui')
                                    <span class="badge bg-success">
                                        Disetujui
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($pembayaran->status == 'Menunggu Verifikasi')

                                    <form action="{{ route('pembayaran.approve', $pembayaran->id) }}"
                                          method="POST"
                                          class="mb-2">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-success btn-sm"
                                                onclick="return confirm('Setujui pembayaran ini?')">
                                            Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('pembayaran.reject', $pembayaran->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <textarea name="catatan_admin"
                                                  class="form-control form-control-sm mb-2"
                                                  placeholder="Alasan penolakan"
                                                  required></textarea>

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Tolak pembayaran ini?')">
                                            Tolak
                                        </button>
                                    </form>

                                @else
                                    <span class="text-muted">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection

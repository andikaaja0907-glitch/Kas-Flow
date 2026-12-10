
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="mb-4">
        <h3>Upload Bukti Pembayaran</h3>
        <p class="text-muted">
            Unggah screenshot transaksi Midtrans untuk diperiksa Admin.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Detail Pembayaran</h5>
        </div>

        <div class="card-body">

            <p>
                <strong>Nama Anggota:</strong>
                {{ $tagihan->anggota->nama }}
            </p>

            <p>
                <strong>Nama Tagihan:</strong>
                {{ $tagihan->nama_tagihan }}
            </p>

            <p>
                <strong>Periode:</strong>
                {{ $tagihan->bulan }} {{ $tagihan->tahun }}
            </p>

            <p>
                <strong>Metode Pembayaran:</strong>
                {{ ucfirst(str_replace('_', ' ', $transaksi->metode_pembayaran)) }}
            </p>

            <hr>

            <h4 class="text-primary mb-4">
                Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
            </h4>

            <div class="alert alert-success">
                <strong>Pembayaran Midtrans berhasil!</strong>
                <br>
                Silakan unggah screenshot bukti transaksi untuk verifikasi Admin.
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pembayaran.store', $tagihan->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Screenshot Bukti Pembayaran
                    </label>

                    <input type="file"
                           name="bukti_pembayaran"
                           class="form-control"
                           accept=".jpg,.jpeg,.png"
                           required>

                    <small class="text-muted">
                        Format JPG, JPEG, PNG. Maksimal 2 MB.
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Kirim Bukti Pembayaran
                    </button>

                    <a href="{{ route('tagihan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection


@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Pembayaran Tagihan</h5>
        </div>

        <div class="card-body">
            <p><strong>Nama Anggota:</strong> {{ $tagihan->anggota->nama }}</p>
            <p><strong>Nama Tagihan:</strong> {{ $tagihan->nama_tagihan }}</p>
            <p><strong>Periode:</strong> {{ $tagihan->bulan }} {{ $tagihan->tahun }}</p>

            <hr>

            <h4 class="text-primary mb-3">
                Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
            </h4>

            <button id="pay-button" class="btn btn-primary">
                Bayar Sekarang
            </button>

            <a href="{{ route('tagihan.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>

<script
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('services.midtrans.client_key') }}">
</script>

<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
    alert('Pembayaran berhasil diproses! Silakan unggah screenshot bukti pembayaran.');
    window.location.href = "{{ route('pembayaran.create', $tagihan->id) }}";
    },
            onPending: function(result) {
                alert('Pembayaran sedang menunggu penyelesaian.');
                window.location.href = "{{ route('tagihan.index') }}";
            },
            onError: function(result) {
                alert('Pembayaran gagal. Silakan coba lagi.');
            },
            onClose: function() {
                alert('Kamu menutup halaman pembayaran.');
            }
        });
    });
</script>

@endsection

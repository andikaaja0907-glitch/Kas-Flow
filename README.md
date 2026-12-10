# KasFlow

Aplikasi web pengelolaan kas organisasi berbasis **Laravel 8**. KasFlow memusatkan data anggota, tagihan iuran, pembayaran online, pengeluaran, dan laporan keuangan dalam satu sistem.

## Fitur Utama

- **Autentikasi dan role**: Admin dan Anggota dengan pembatasan akses melalui middleware.
- **Dashboard**: total saldo kas, pemasukan, pengeluaran, dan jumlah anggota.
- **Manajemen anggota** (Admin): tambah, ubah, hapus data anggota.
- **Manajemen tagihan** (Admin): buat tagihan iuran per anggota, periode, dan jatuh tempo.
- **Pembayaran via Midtrans Snap** (Anggota): bayar tagihan secara online, status tercatat otomatis lewat webhook.
- **Upload bukti pembayaran** (Anggota): screenshot JPG/PNG maksimal 2 MB.
- **Verifikasi pembayaran** (Admin): setujui atau tolak bukti beserta alasan.
- **Manajemen pengeluaran**: Admin mencatat pengeluaran, Anggota dapat melihatnya.
- **Riwayat transaksi** dan **laporan keuangan** bulanan dengan cetak dan unduh PDF.

## Alur Pembayaran

1. Admin membuat tagihan untuk anggota (status: Belum Bayar).
2. Anggota membayar melalui Midtrans Snap.
3. Midtrans mengirim notifikasi ke `/api/midtrans/notification` (signature dan nominal divalidasi).
4. Anggota mengunggah bukti pembayaran (status: Menunggu Verifikasi).
5. Admin menyetujui, lalu tagihan menjadi Lunas.

## Teknologi

- PHP ^7.3, Laravel 8, Laravel UI
- MySQL
- Bootstrap 5, Blade
- Midtrans (midtrans-php) mode sandbox
- barryvdh/laravel-dompdf

## Instalasi

```bash
git clone https://github.com/USERNAME/kasflow.git
cd kasflow
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database dan kunci Midtrans pada file `.env`:

```env
DB_DATABASE=kas_db
DB_USERNAME=root
DB_PASSWORD=

MIDTRANS_MERCHANT_ID=
MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_SIGNATURE_KEY=
MIDTRANS_IS_PRODUCTION=false
```

Lanjutkan dengan:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Registrasi publik dinonaktifkan, jadi buat akun admin pertama secara manual, misalnya lewat `php artisan tinker` dengan mengisi kolom `role` bernilai `admin`.

## Dokumentasi

Laporan lengkap (latar belakang, ERD, struktur tabel, dan tangkapan layar) ada di folder [`docs/`](docs/).

## Pengembang

[Andika Sabriansyah] - [231011401539] - [07TPLP023]

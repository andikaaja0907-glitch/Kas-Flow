
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Anggota;
use App\Models\Tagihan;

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengeluaranController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('home');
});

// Autentikasi
Auth::routes(['register' => false]);

// Semua halaman wajib login
Route::middleware(['auth'])->group(function () {

    // Dashboard Dinamis
    Route::get('/home', function () {

        // Total pemasukan dari pembayaran yang disetujui
        $totalPemasukan = Tagihan::whereIn(
            'id',
            Pembayaran::where('status', 'Disetujui')
                ->select('tagihan_id')
        )->sum('nominal');

        // Total pengeluaran
        $totalPengeluaran = Pengeluaran::sum('nominal');

        // Saldo kas
        $totalSaldo = $totalPemasukan - $totalPengeluaran;

        // Total anggota
        $totalAnggota = Anggota::count();

        // Lima pengeluaran terbaru
        $pengeluaranTerbaru = Pengeluaran::latest('tanggal')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'totalSaldo',
            'totalAnggota',
            'pengeluaranTerbaru'
        ));

    })->name('home');

    // Tagihan
    Route::get('/tagihan', [TagihanController::class, 'index'])
        ->name('tagihan.index');

    // Pengeluaran - Admin dan Anggota dapat melihat
    Route::get('/pengeluaran', [PengeluaranController::class, 'index'])
        ->name('pengeluaran.index');

    // Menu khusus Admin
    Route::middleware(['role:admin'])->group(function () {

        // CRUD Anggota
        Route::resource('anggota', AnggotaController::class);

        // CRUD Tagihan
        Route::resource('tagihan', TagihanController::class)
            ->except(['index', 'show']);

        // CRUD Pengeluaran
        Route::resource('pengeluaran', PengeluaranController::class)
            ->except(['index', 'show']);

        // Pembayaran
        Route::get('/pembayaran', [PembayaranController::class, 'index'])
            ->name('pembayaran.index');

        // Setujui pembayaran
        Route::patch('/pembayaran/{id}/setujui', [PembayaranController::class, 'approve'])
            ->name('pembayaran.approve');

        // Tolak pembayaran
        Route::patch('/pembayaran/{id}/tolak', [PembayaranController::class, 'reject'])
            ->name('pembayaran.reject');
    });

    // Menu khusus Anggota
    Route::middleware(['role:anggota'])->group(function () {

        // Membuka pembayaran Midtrans
        Route::get('/tagihan/{id}/bayar', [PaymentController::class, 'pay'])
            ->name('tagihan.bayar');

        // Form upload bukti pembayaran
        Route::get('/tagihan/{id}/upload-bukti', [PembayaranController::class, 'create'])
            ->name('pembayaran.create');

        // Menyimpan bukti pembayaran
        Route::post('/tagihan/{id}/upload-bukti', [PembayaranController::class, 'store'])
            ->name('pembayaran.store');
    });

    // Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    // Download PDF
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
        ->name('laporan.pdf');
});

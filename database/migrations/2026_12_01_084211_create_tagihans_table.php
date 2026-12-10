
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTagihansTable extends Migration
{
    public function up()
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tabel anggota
            $table->foreignId('anggota_id')
                  ->constrained('anggotas')
                  ->onDelete('cascade');

            $table->string('nama_tagihan');
            $table->decimal('nominal', 12, 2);
            $table->string('bulan', 20);
            $table->year('tahun');

            $table->enum('status', [
                'Belum Bayar',
                'Menunggu Verifikasi',
                'Lunas'
            ])->default('Belum Bayar');

            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tagihans');
    }
}

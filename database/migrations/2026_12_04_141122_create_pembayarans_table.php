
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePembayaransTable extends Migration
{
    public function up()
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('tagihan_id');

            $table->string('metode_pembayaran');
            $table->string('bukti_pembayaran');

            $table->enum('status', [
                'Menunggu Verifikasi',
                'Disetujui',
                'Ditolak'
            ])->default('Menunggu Verifikasi');

            $table->text('catatan_admin')->nullable();

            $table->timestamp('tanggal_pembayaran')->nullable();
            $table->timestamp('tanggal_verifikasi')->nullable();

            $table->timestamps();

            $table->foreign('tagihan_id')
                ->references('id')
                ->on('tagihans')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayarans');
    }
}


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransaksisTable extends Migration
{
    public function up()
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tagihan_id')
                  ->constrained('tagihans')
                  ->onDelete('cascade');

            $table->string('order_id')->unique();
            $table->string('transaction_id')->nullable();
            $table->string('metode_pembayaran')->nullable();
            $table->decimal('nominal', 12, 2);
            $table->enum('status', [
                'Pending',
                'Lunas',
                'Gagal',
                'Kedaluwarsa'
            ])->default('Pending');

            $table->timestamp('tanggal_pembayaran')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksis');
    }
}

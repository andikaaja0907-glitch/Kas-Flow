<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'tagihan_id',
        'order_id',
        'transaction_id',
        'metode_pembayaran',
        'nominal',
        'status',
        'tanggal_pembayaran',
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Tagihan extends Model
{
    use HasFactory;

    protected $fillable = [
        'anggota_id',
        'nama_tagihan',
        'nominal',
        'bulan',
        'tahun',
        'status',
        'tanggal_jatuh_tempo'
    ];

    // Relasi ke tabel anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function transaksis()
{
    return $this->hasMany(Transaksi::class);
}

    // Relasi ke Pembayaran
public function pembayarans()
{
    return $this->hasMany(Pembayaran::class);
}
}

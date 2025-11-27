<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualans';

    protected $fillable = [
        'TanggalPenjualan',
        'pelanggan_id',
        'subtotal',
        'TotalHarga',
        'diskon',
        'tunai',
        'kembalian'
    ];

    // relasi: penjualan memiliki banyak detail penjualan
    public function detailpenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_id');
    }

    // relasi: penjualan milik seorang pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }
}

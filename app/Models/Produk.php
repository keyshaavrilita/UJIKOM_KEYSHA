<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';
    protected $fillable =[
        'NamaProduk',
        'JenisID',
        'Harga',
        'Stok',
        'Foto',
    ];

    // produk memiliki satu jenis
    public function JenisProduk()
    {
        return $this->belongsTo(JenisProduk::class, 'JenisID');
    }

    // produk bisa memiliki banyak detail penjualan
    public function DetailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'produk_id');
    }
}

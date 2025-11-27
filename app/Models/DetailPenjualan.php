<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class DetailPenjualan extends Model
{
    use HasFactory;

    protected $table = 'detailpenjualans';
    protected $fillable =[
        'penjualan_id',
        'produk_id',
        'jumlah',
        'subtotal',
        'qty'
    ];

    // detail penjualan milik satu penjualan
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'penjualan_id', 'id');
    }

    // detail penjualan mengacu pada satu produk

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'id');
    }

    // detail penjualan mengacu pada satu jenis produk melalui produk
    public function jenisProduk()
    {
        return $this->produk->jenisProduk();
    }
}

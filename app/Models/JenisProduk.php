<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class JenisProduk extends Model
{
    use HasFactory;

    protected $table = 'jenisproduks';
    protected $fillable =[
        'NamaJenis',
    ];

    // jenis produk bisa memiliki banyak produk
    public function produk()
    {
        return $this->hasMany(Produk::class, 'JenisID');
    }
}

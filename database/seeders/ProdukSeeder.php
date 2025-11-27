<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('produks')->insert([
            [
                'NamaProduk' => 'Blouse Rouffle Elegan',
                'JenisID' => 1,
                'harga' => 85000.00,
                'stok' => 10,
                'Foto' => 'Blouse.jpg',
            ],
            [
                'NamaProduk' => 'Dress Satin',
                'JenisID' => 2,
                'harga' => 105000.00,
                'stok' => 10,
                'Foto' => 'Dress.jpg',
            ],
            [
                'NamaProduk' => 'Topi Bunga',
                'JenisID' => 3,
                'harga' => 55000.00,
                'stok' => 10,
                'Foto' => 'Topi.jpg',
            ]
        ]);
    }
}

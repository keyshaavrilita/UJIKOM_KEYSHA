<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\DetailPenjualan;

class DetailPenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('detailpenjualans')->insert([
            [
                'penjualan_id' => 1,
                'produk_id' => 1,
                'jumlah' => 1,
                'subtotal' => 85000.00
            ]
        ]);
    }
}

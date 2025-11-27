<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Penjualan;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('penjualans')->insert([
            [
                'TanggalPenjualan' => '2025-11-23',
                'subtotal' => 85000.00,
                'TotalHarga' => 85000.00,
                'pelanggan_id' => 1,
                'tunai' => 85000.00,
                'kembalian' => 0,
            ]
        ]);
    }
}

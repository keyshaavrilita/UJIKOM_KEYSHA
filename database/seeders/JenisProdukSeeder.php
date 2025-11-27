<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\JenisProduk;

class JenisProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jenisproduks')->insert([
            [
                'NamaJenis' => 'Atasan',
            ],
            [
                'NamaJenis' => 'Bawahan',
            ],
            [
                'NamaJenis' => 'Dress',
            ],
            [
                'NamaJenis' => 'Outerwear',
            ],
            [
                'NamaJenis' => 'Aksesoris',
            ],
        ]);
    }
}

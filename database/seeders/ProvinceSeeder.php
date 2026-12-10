<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        Province::firstOrCreate(
            ['code' => 'NTB'],
            ['name' => 'Nusa Tenggara Barat']
        );

        Province::firstOrCreate(
            ['code' => 'NTT'],
            ['name' => 'Nusa Tenggara Timur']
        );

        Province::firstOrCreate(
            ['code' => 'SUMSEL'],
            ['name' => 'Sumatera Selatan']
        );
    }
}

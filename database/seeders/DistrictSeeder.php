<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        // Kota Palembang
        $city = City::where('code', '16.71')->firstOrFail();

        District::create([
            'city_id' => $city->id,
            'code' => '16.71.01',
            'name' => 'Ilir Barat II',
        ]);

        District::create([
            'city_id' => $city->id,
            'code' => '16.71.02',
            'name' => 'Seberang Ulu I',
        ]);

        // Kota Pagar Alam
        $city = City::where('code', '16.72')->firstOrFail();

        District::create([
            'city_id' => $city->id,
            'code' => '16.72.01',
            'name' => 'Pagar Alam Utara',
        ]);

        District::create([
            'city_id' => $city->id,
            'code' => '16.72.02',
            'name' => 'Pagar Alam Selatan',
        ]);

        // Kota Lubuk Linggau
        $city = City::where('code', '16.73')->firstOrFail();

        District::create([
            'city_id' => $city->id,
            'code' => '16.73.01',
            'name' => 'Lubuk Linggau Barat I',
        ]);

        District::create([
            'city_id' => $city->id,
            'code' => '16.73.02',
            'name' => 'Lubuk Linggau Timur I',
        ]);

        // Kota Prabumulih
        $city = City::where('code', '16.74')->firstOrFail();

        District::create([
            'city_id' => $city->id,
            'code' => '16.74.01',
            'name' => 'Prabumulih Barat',
        ]);

        District::create([
            'city_id' => $city->id,
            'code' => '16.74.02',
            'name' => 'Prabumulih Timur',
        ]);
    }
}

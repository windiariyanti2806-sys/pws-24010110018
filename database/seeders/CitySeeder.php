<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'NTT')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '53.01', 'name' => 'Kabupaten Kupang']);
        City::create(['province_id' => $province->id, 'code' => '53.02', 'name' => 'Kabupaten Timor Tengah Selatan']);
        City::create(['province_id' => $province->id, 'code' => '53.03', 'name' => 'Kabupaten Timor Tengah Utara']);
        City::create(['province_id' => $province->id, 'code' => '53.71', 'name' => 'Kota Kupang']);
    }
}

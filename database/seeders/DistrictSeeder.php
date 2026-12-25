<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $city = City::where('code', '53.01')->firstOrFail();
        District::create(['city_id' => $city->id, 'code' => '53.01.04', 'name' => 'Semau']);
        District::create(['city_id' => $city->id, 'code' => '53.01.05', 'name' => 'Kupang Barat']);

        $city = City::where('code', '53.02')->firstOrFail();
        District::create(['city_id' => $city->id, 'code' => '53.02.01', 'name' => 'Kota Soe']);
        District::create(['city_id' => $city->id, 'code' => '53.02.02', 'name' => 'Mollo Selatan']);

        $city = City::where('code', '53.03')->firstOrFail();
        District::create(['city_id' => $city->id, 'code' => '53.03.01', 'name' => 'Miomaffo Timur']);
        District::create(['city_id' => $city->id, 'code' => '53.03.02', 'name' => 'Miomaffo Barat']);

        $city = City::where('code', '53.71')->firstOrFail();
        District::create(['city_id' => $city->id, 'code' => '53.71.01', 'name' => 'Alak']);
        District::create(['city_id' => $city->id, 'code' => '53.71.02', 'name' => 'Maulafa']);
    }
}

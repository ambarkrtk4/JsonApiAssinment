<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mh = State::where('name', 'Maharashtra')->first();
        $gj = State::where('name', 'Gujarat')->first();
        $ca = State::where('name', 'California')->first();

        City::insert([
            ['name' => 'Pune', 'state_id' => $mh->id],
            ['name' => 'Mumbai', 'state_id' => $mh->id],
            ['name' => 'Ahmedabad', 'state_id' => $gj->id],
            ['name' => 'Los Angeles', 'state_id' => $ca->id],
        ]);
    }
}

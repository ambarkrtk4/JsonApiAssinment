<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $india = Country::where('name', 'India')->first();
        $usa = Country::where('name', 'USA')->first();

        State::insert([
            ['name' => 'Maharashtra', 'country_id' => $india->id],
            ['name' => 'Gujarat', 'country_id' => $india->id],
            ['name' => 'California', 'country_id' => $usa->id],
        ]);
    }
}

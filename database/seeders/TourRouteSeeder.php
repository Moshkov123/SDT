<?php

namespace Database\Seeders;

use App\Models\TourRoute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TourRouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            TourRoute::factory(1300)->create();
    }
}

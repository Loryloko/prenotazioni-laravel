<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create(['name' => 'Taglio', 'duration' => 30, 'price' => 20]);
        Service::create(['name' => 'Barba', 'duration' => 15, 'price' => 10]);
        Service::create(['name' => 'Colore', 'duration' => 45, 'price' => 25]);
    }
}

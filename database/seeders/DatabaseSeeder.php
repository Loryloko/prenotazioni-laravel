<?php

namespace Database\Seeders;

use App\Models\Operator;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Demo',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Cliente Demo',
            'email' => 'cliente@example.com',
        ]);

        $this->call(ServiceSeeder::class);

        $services = Service::all();

        $marco = Operator::factory()->create(['name' => 'Marco']);
        $giulia = Operator::factory()->create(['name' => 'Giulia']);

        $marco->services()->attach($services);
        $giulia->services()->attach($services);

        foreach ([1, 2, 3, 4, 5] as $weekday) {
            $marco->workingHours()->createMany([
                ['weekday' => $weekday, 'start_time' => '09:00', 'end_time' => '13:00'],
                ['weekday' => $weekday, 'start_time' => '14:00', 'end_time' => '18:00'],
            ]);
        }

        foreach ([2, 3, 4, 5, 6] as $weekday) {
            $giulia->workingHours()->create([
                'weekday' => $weekday,
                'start_time' => '10:00',
                'end_time' => '19:00',
            ]);
        }
    }
}
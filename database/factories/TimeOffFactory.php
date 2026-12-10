<?php

namespace Database\Factories;

use App\Models\Operator;
use App\Models\TimeOff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TimeOff>
 */
class TimeOffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'operator_id' => Operator::factory(),
            'start_date' => '2026-12-24',
            'end_date' => '2026-12-26',
            'reason' => null,

        ];
    }
}

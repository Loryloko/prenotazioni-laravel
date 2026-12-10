<?php

use App\Models\Operator;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('il seeder crea i dati demo', function () {
    $this->seed();

    expect(User::where('email', 'admin@example.com')->first()->role)->toBe('admin')
        ->and(User::where('email', 'cliente@example.com')->exists())->toBeTrue()
        ->and(Service::count())->toBe(3)
        ->and(Operator::count())->toBe(2)
        ->and(Operator::where('name', 'Marco')->first()->workingHours)->toHaveCount(10);
});
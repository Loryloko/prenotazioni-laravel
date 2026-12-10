<?php

use App\Models\Operator;
use App\Models\Service;
use App\Models\User;
use App\Services\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function slotTimes(Operator $operator, Service $service, string $date): array
{
    return app(AvailabilityService::class)
        ->slotsFor($operator, $service, CarbonImmutable::parse($date))
        ->map(fn ($slot) => $slot->format('H:i'))
        ->all();
}

beforeEach(function () {
    $this->travelTo('2026-12-10 12:00');

    $this->service = Service::factory()->create(['duration' => 60]);
    $this->operator = Operator::factory()->create();
    $this->operator->workingHours()->create([
        'weekday' => 1,
        'start_time' => '09:00',
        'end_time' => '13:00',
    ]);
});

test('genera gli slot dentro il turno di lavoro', function () {
    expect(slotTimes($this->operator, $this->service, '2026-12-14'))
        ->toBe(['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00']);
});

test('non genera slot nei giorni senza orario', function () {
    expect(slotTimes($this->operator, $this->service, '2026-12-15'))->toBeEmpty();
});

test('un servizio lungo lascia meno slot a fine turno', function () {
    $longService = Service::factory()->create(['duration' => 90]);

    expect(slotTimes($this->operator, $longService, '2026-12-14'))
        ->toBe(['09:00', '09:30', '10:00', '10:30', '11:00', '11:30']);
});

test('non genera slot durante le ferie', function () {
    $this->operator->timeOffs()->create([
        'start_date' => '2026-12-14',
        'end_date' => '2026-12-14',
    ]);

    expect(slotTimes($this->operator, $this->service, '2026-12-14'))->toBeEmpty();
});

test('esclude gli slot che si sovrappongono a una prenotazione', function () {
    $this->operator->bookings()->create([
        'service_id' => $this->service->id,
        'user_id' => User::factory()->create()->id,
        'starts_at' => '2026-12-14 10:00',
        'ends_at' => '2026-12-14 11:00',
    ]);

    expect(slotTimes($this->operator, $this->service, '2026-12-14'))
        ->toBe(['09:00', '11:00', '11:30', '12:00']);
});

test('esclude gli slot già passati', function () {
    $this->travelTo('2026-12-14 10:15');

    expect(slotTimes($this->operator, $this->service, '2026-12-14'))
        ->toBe(['10:30', '11:00', '11:30', '12:00']);
});
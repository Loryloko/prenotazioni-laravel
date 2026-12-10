<?php

use App\Mail\BookingReminder;
use App\Models\Booking;
use App\Models\Operator;
use App\Models\Service;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

function reminderBooking(object $test, string $startsAt, array $overrides = []): Booking
{
    return $test->operator->bookings()->create(array_merge([
        'service_id' => $test->service->id,
        'user_id' => $test->client->id,
        'starts_at' => $startsAt,
        'ends_at' => CarbonImmutable::parse($startsAt)->addHour(),
    ], $overrides));
}

beforeEach(function () {
    $this->travelTo('2026-12-10 12:00');
    Mail::fake();

    $this->service = Service::factory()->create(['duration' => 60]);
    $this->operator = Operator::factory()->create();
    $this->client = User::factory()->create();
});

test('manda il promemoria per le prenotazioni di domani', function () {
    $booking = reminderBooking($this, '2026-12-11 10:00');

    $this->artisan('bookings:send-reminders')->assertSuccessful();

    Mail::assertQueued(BookingReminder::class, 1);
    expect($booking->fresh()->reminder_sent_at)->not->toBeNull();
});

test('non manda promemoria per le prenotazioni di altri giorni', function () {
    reminderBooking($this, '2026-12-10 15:00');
    reminderBooking($this, '2026-12-12 10:00');

    $this->artisan('bookings:send-reminders')->assertSuccessful();

    Mail::assertNothingQueued();
});

test('non manda promemoria per le prenotazioni annullate', function () {
    reminderBooking($this, '2026-12-11 10:00', ['status' => 'cancelled']);

    $this->artisan('bookings:send-reminders')->assertSuccessful();

    Mail::assertNothingQueued();
});

test('non manda due volte lo stesso promemoria', function () {
    reminderBooking($this, '2026-12-11 10:00');

    $this->artisan('bookings:send-reminders');
    $this->artisan('bookings:send-reminders');

    Mail::assertQueued(BookingReminder::class, 1);
});

test('non rimanda il promemoria se è già stato inviato', function () {
    reminderBooking($this, '2026-12-11 10:00', ['reminder_sent_at' => now()]);

    $this->artisan('bookings:send-reminders')->assertSuccessful();

    Mail::assertNothingQueued();
});
<?php

use App\Models\Booking;
use App\Models\Operator;
use App\Models\Service;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeBooking($test, User $user, string $startsAt = '2026-12-14 10:00'): Booking
{
    return $test->operator->bookings()->create([
        'service_id' => $test->service->id,
        'user_id' => $user->id,
        'starts_at' => $startsAt,
        'ends_at' => CarbonImmutable::parse($startsAt)->addHour(),
    ]);
}

beforeEach(function () {
    $this->withoutVite();
    $this->travelTo('2026-12-10 12:00');

    $this->service = Service::factory()->create(['duration' => 60]);
    $this->operator = Operator::factory()->create();
    $this->operator->services()->attach($this->service);
    $this->operator->workingHours()->create([
        'weekday' => 1,
        'start_time' => '09:00',
        'end_time' => '13:00',
    ]);

    $this->owner = User::factory()->create();
    $this->stranger = User::factory()->create();
});

test('il proprietario può annullare la sua prenotazione', function () {
    $booking = makeBooking($this, $this->owner);

    $this->actingAs($this->owner)
        ->patch(route('bookings.cancel', $booking))
        ->assertRedirect(route('bookings.index'));

    expect($booking->fresh()->status)->toBe('cancelled');
});

test('un altro utente non può annullare la prenotazione', function () {
    $booking = makeBooking($this, $this->owner);

    $this->actingAs($this->stranger)
        ->patch(route('bookings.cancel', $booking))
        ->assertForbidden();

    expect($booking->fresh()->status)->toBe('confirmed');
});

test('un admin può annullare qualsiasi prenotazione', function () {
    $booking = makeBooking($this, $this->owner);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->patch(route('bookings.cancel', $booking))
        ->assertRedirect(route('bookings.index'));

    expect($booking->fresh()->status)->toBe('cancelled');
});

test('un ospite viene mandato al login', function () {
    $booking = makeBooking($this, $this->owner);

    $this->patch(route('bookings.cancel', $booking))
        ->assertRedirect(route('login'));

    expect($booking->fresh()->status)->toBe('confirmed');
});

test('non si può annullare una prenotazione già passata', function () {
    $booking = makeBooking($this, $this->owner, '2026-12-09 10:00');

    $this->actingAs($this->owner)
        ->patch(route('bookings.cancel', $booking))
        ->assertStatus(422);

    expect($booking->fresh()->status)->toBe('confirmed');
});

test('non si può annullare due volte la stessa prenotazione', function () {
    $booking = makeBooking($this, $this->owner);
    $booking->update(['status' => 'cancelled']);

    $this->actingAs($this->owner)
        ->patch(route('bookings.cancel', $booking))
        ->assertStatus(422);
});

test('dopo l\'annullamento lo slot torna prenotabile', function () {
    $booking = makeBooking($this, $this->owner);

    $this->actingAs($this->owner)->patch(route('bookings.cancel', $booking));

    $this->actingAs($this->stranger)
        ->post(route('bookings.store'), [
            'service_id' => $this->service->id,
            'operator_id' => $this->operator->id,
            'starts_at' => '2026-12-14 10:00',
        ])
        ->assertSessionHasNoErrors();

    expect($this->operator->bookings()->where('status', 'confirmed')->count())->toBe(1);
});
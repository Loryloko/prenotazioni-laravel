<?php

use App\Models\Operator;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Mail\BookingConfirmed;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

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

    $this->client = User::factory()->create();
});

function bookingData(object $test, string $startsAt): array
{
    return [
        'service_id' => $test->service->id,
        'operator_id' => $test->operator->id,
        'starts_at' => $startsAt,
    ];
}

test('un ospite viene mandato al login', function () {
    $this->post(route('bookings.store'), bookingData($this, '2026-12-14 10:00'))
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('bookings', 0);
});

test('un cliente può prenotare uno slot libero', function () {
    $this->actingAs($this->client)
        ->post(route('bookings.store'), bookingData($this, '2026-12-14 10:00'))
        ->assertRedirect(route('bookings.index'));

    $booking = $this->operator->bookings()->first();

    expect($booking->user_id)->toBe($this->client->id)
        ->and($booking->starts_at->format('H:i'))->toBe('10:00')
        ->and($booking->ends_at->format('H:i'))->toBe('11:00');
});

test('non si può prenotare uno slot già occupato', function () {
    $this->operator->bookings()->create([
        'service_id' => $this->service->id,
        'user_id' => User::factory()->create()->id,
        'starts_at' => '2026-12-14 10:00',
        'ends_at' => '2026-12-14 11:00',
    ]);

    $this->actingAs($this->client)
        ->post(route('bookings.store'), bookingData($this, '2026-12-14 10:00'))
        ->assertSessionHasErrors('starts_at');

    $this->assertDatabaseCount('bookings', 1);
});

test('non si può prenotare uno slot che si sovrappone a un\'altra prenotazione', function () {
    $this->operator->bookings()->create([
        'service_id' => $this->service->id,
        'user_id' => User::factory()->create()->id,
        'starts_at' => '2026-12-14 10:00',
        'ends_at' => '2026-12-14 11:00',
    ]);

    $this->actingAs($this->client)
        ->post(route('bookings.store'), bookingData($this, '2026-12-14 10:30'))
        ->assertSessionHasErrors('starts_at');

    $this->assertDatabaseCount('bookings', 1);
});

test('non si può prenotare fuori dall\'orario di lavoro', function () {
    $this->actingAs($this->client)
        ->post(route('bookings.store'), bookingData($this, '2026-12-14 20:00'))
        ->assertSessionHasErrors('starts_at');

    $this->assertDatabaseCount('bookings', 0);
});

test('non si può prenotare un servizio che l\'operatore non offre', function () {
    $otherService = Service::factory()->create(['duration' => 30]);

    $this->actingAs($this->client)
        ->post(route('bookings.store'), [
            'service_id' => $otherService->id,
            'operator_id' => $this->operator->id,
            'starts_at' => '2026-12-14 10:00',
        ])
        ->assertStatus(422);

    $this->assertDatabaseCount('bookings', 0);
});

test('non si può prenotare con un operatore disattivato', function () {
    $this->operator->update(['active' => false]);

    $this->actingAs($this->client)
        ->post(route('bookings.store'), bookingData($this, '2026-12-14 10:00'))
        ->assertNotFound();

    $this->assertDatabaseCount('bookings', 0);
});

test('alla prenotazione viene messa in coda la mail di conferma', function () {
    Mail::fake();

    $this->actingAs($this->client)
        ->post(route('bookings.store'), bookingData($this, '2026-12-14 10:00'));

    Mail::assertQueued(BookingConfirmed::class, function ($mail) {
        return $mail->hasTo($this->client->email)
            && $mail->booking->starts_at->format('H:i') === '10:00';
    });
});

test('se lo slot è occupato non parte nessuna mail', function () {
    Mail::fake();

    $this->operator->bookings()->create([
        'service_id' => $this->service->id,
        'user_id' => User::factory()->create()->id,
        'starts_at' => '2026-12-14 10:00',
        'ends_at' => '2026-12-14 11:00',
    ]);

    $this->actingAs($this->client)
        ->post(route('bookings.store'), bookingData($this, '2026-12-14 10:00'));

    Mail::assertNothingQueued();
});

test('la mail di conferma mostra i dettagli della prenotazione', function () {
    $booking = $this->operator->bookings()->create([
        'service_id' => $this->service->id,
        'user_id' => $this->client->id,
        'starts_at' => '2026-12-14 10:00',
        'ends_at' => '2026-12-14 11:00',
    ]);

    $mailable = new BookingConfirmed($booking);

    $mailable->assertSeeInHtml($this->service->name);
    $mailable->assertSeeInHtml('14/12/2026 10:00');
});
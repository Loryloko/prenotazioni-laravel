<?php

use App\Models\Operator;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->travelTo('2026-12-10 12:00');

    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->client = User::factory()->create(['name' => 'Mario Rossi']);

    $this->service = Service::factory()->create(['duration' => 60]);
    $this->operator = Operator::factory()->create(['name' => 'Marco']);

    $this->booking = $this->operator->bookings()->create([
        'service_id' => $this->service->id,
        'user_id' => $this->client->id,
        'starts_at' => '2026-12-14 10:00',
        'ends_at' => '2026-12-14 11:00',
    ]);
});

test('un cliente non può aprire l\'agenda', function () {
    $this->actingAs($this->client)
        ->get(route('admin.bookings.index'))
        ->assertForbidden();
});

test('l\'admin vede le prenotazioni del giorno scelto', function () {
    $otherClient = User::factory()->create(['name' => 'Luigi Verdi']);
    $this->operator->bookings()->create([
        'service_id' => $this->service->id,
        'user_id' => $otherClient->id,
        'starts_at' => '2026-12-15 10:00',
        'ends_at' => '2026-12-15 11:00',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.bookings.index', ['date' => '2026-12-14']))
        ->assertOk()
        ->assertSee('Marco')
        ->assertSee('Mario Rossi')
        ->assertDontSee('Luigi Verdi');
});

test('una data non valida viene rifiutata', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.bookings.index', ['date' => 'ciao']))
        ->assertSessionHasErrors('date');
});

test('l\'admin può annullare una prenotazione dall\'agenda', function () {
    $this->actingAs($this->admin)
        ->patch(route('admin.bookings.cancel', $this->booking))
        ->assertRedirect();

    expect($this->booking->fresh()->status)->toBe('cancelled');
});

test('un cliente non può usare l\'annullamento dell\'admin', function () {
    $this->actingAs($this->client)
        ->patch(route('admin.bookings.cancel', $this->booking))
        ->assertForbidden();

    expect($this->booking->fresh()->status)->toBe('confirmed');
});

test('l\'admin non può annullare una prenotazione già passata', function () {
    $past = $this->operator->bookings()->create([
        'service_id' => $this->service->id,
        'user_id' => $this->client->id,
        'starts_at' => '2026-12-09 10:00',
        'ends_at' => '2026-12-09 11:00',
    ]);

    $this->actingAs($this->admin)
        ->patch(route('admin.bookings.cancel', $past))
        ->assertStatus(422);

    expect($past->fresh()->status)->toBe('confirmed');
});
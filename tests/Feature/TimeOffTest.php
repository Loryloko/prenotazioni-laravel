<?php

use App\Models\Operator;
use App\Models\TimeOff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('un admin può aggiungere ferie a un operatore', function () {
    $operator = Operator::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.operators.time-offs.store', $operator), [
            'start_date' => '2026-12-24',
            'end_date' => '2026-12-26',
            'reason' => 'Natale',
        ])
        ->assertRedirect(route('admin.operators.time-offs.index', $operator));

    expect($operator->timeOffs)->toHaveCount(1);
});

test('la fine delle ferie non può precedere l\'inizio', function () {
    $operator = Operator::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.operators.time-offs.store', $operator), [
            'start_date' => '2026-12-26',
            'end_date' => '2026-12-24',
        ])
        ->assertSessionHasErrors('end_date');

    $this->assertDatabaseCount('time_offs', 0);
});

test('le ferie possono durare un solo giorno', function () {
    $operator = Operator::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.operators.time-offs.store', $operator), [
            'start_date' => '2026-12-24',
            'end_date' => '2026-12-24',
        ])
        ->assertSessionHasNoErrors();

    expect($operator->timeOffs)->toHaveCount(1);
});

test('un admin può eliminare delle ferie', function () {
    $operator = Operator::factory()->create();
    $timeOff = TimeOff::factory()->for($operator)->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.time-offs.destroy', $timeOff))
        ->assertRedirect(route('admin.operators.time-offs.index', $operator));

    $this->assertDatabaseMissing('time_offs', ['id' => $timeOff->id]);
});
<?php

use App\Models\Operator;
use App\Models\User;
use App\Models\WorkingHour;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('un admin può aggiungere un orario a un operatore', function () {
    $operator = Operator::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.operators.working-hours.store', $operator), [
            'weekday' => 1,
            'start_time' => '09:00',
            'end_time' => '13:00',
        ])
        ->assertRedirect(route('admin.operators.working-hours.index', $operator));

    expect($operator->workingHours)->toHaveCount(1);
});

test('la fine non può precedere l\'inizio', function () {
    $operator = Operator::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.operators.working-hours.store', $operator), [
            'weekday' => 1,
            'start_time' => '10:00',
            'end_time' => '08:00',
        ])
        ->assertSessionHasErrors('end_time');

    $this->assertDatabaseCount('working_hours', 0);
});

test('un admin può eliminare un orario', function () {
    $operator = Operator::factory()->create();
    $hour = WorkingHour::factory()->for($operator)->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.working-hours.destroy', $hour))
        ->assertRedirect(route('admin.operators.working-hours.index', $operator));

    $this->assertDatabaseMissing('working_hours', ['id' => $hour->id]);
});
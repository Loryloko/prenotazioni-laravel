<?php

use App\Models\Operator;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('un admin può creare un operatore con due servizi', function () {
    $services = Service::factory()->count(2)->create();

    $this->actingAs($this->admin)
        ->post(route('admin.operators.store'), [
            'name' => 'Marco',
            'active' => '1',
            'services' => $services->pluck('id')->all(),
        ])
        ->assertRedirect(route('admin.operators.index'));

    $operator = Operator::where('name', 'Marco')->first();

    expect($operator->services)->toHaveCount(2);
});

test('un admin può modificare i servizi di un operatore', function () {
    $operator = Operator::factory()->create();
    $oldService = Service::factory()->count(2)->create();
    $newService = Service::factory()->create();
    $operator->services()->attach($oldService);


    $this->actingAs($this->admin)
        ->put(route('admin.operators.update', $operator), [
            'name' => 'Marco',
            'active' => '1',
            'services' => [$newService->id],
        ])
        ->assertRedirect(route('admin.operators.index'));

    expect($operator->fresh()->name)->toBe('Marco');
    expect($operator->services()->pluck('services.id')->all())->toBe([$newService->id]);

});

test('un admin può eliminare un operatore', function () {
    $operator = Operator::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.operators.destroy', $operator))
        ->assertRedirect(route('admin.operators.index'));

    $this->assertDatabaseMissing('operators', ['id' => $operator->id]);
});
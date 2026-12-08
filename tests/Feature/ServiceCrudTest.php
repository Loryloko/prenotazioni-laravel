<?php

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('un admin può creare un servizio', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.services.store'), [
            'name' => 'Piega',
            'duration' => 30,
            'price' => '15,50',
        ])
        ->assertRedirect(route('admin.services.index'));

    $this->assertDatabaseHas('services', ['name' => 'Piega', 'price' => 15.50]);
});

test('un admin può modificare un servizio', function () {
    $service = Service::factory()->create(['name' => 'Taglio', 'duration' => 45, 'price' => 20.00]);

    $this->actingAs($this->admin)
        ->put(route('admin.services.update', $service), [
            'name' => 'Taglio e piega',
            'duration' => 60,
            'price' => '30,00',
        ])
        ->assertRedirect(route('admin.services.index'));

    $this->assertDatabaseHas('services', ['name' => 'Taglio e piega', 'duration' => 60, 'price' => 30.00]);
});

test('un admin può eliminare un servizio', function () {
    $service = Service::factory()->create(['name' => 'Taglio', 'duration' => 45, 'price' => 20.00]);

    $this->actingAs($this->admin)
        ->delete(route('admin.services.destroy', $service))
        ->assertRedirect(route('admin.services.index'));

    $this->assertDatabaseMissing('services', ['name' => 'Taglio']);
});

test('non si può creare un servizio con durata zero', function () {
    // invia la richiesta come nel primo test, con duration => 0
    $this->actingAs($this->admin)
        ->post(route('admin.services.store'), [
            'name' => 'Servizio non valido',
            'duration' => 0,
            'price' => '10,00',
        ])
        ->assertSessionHasErrors('duration');
    // controlla l'errore con assertSessionHasErrors('duration')
    $this->assertDatabaseMissing('services', ['name' => 'Servizio non valido']);
    // controlla che la tabella sia vuota con assertDatabaseCount('services', 0)
    $this->assertDatabaseCount('services', 0);
});
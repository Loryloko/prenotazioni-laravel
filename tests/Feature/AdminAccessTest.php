<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('un admin vede la dashboard', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/admin')->assertOk();
});

test('un utente non admin non vede la dashboard', function(){
    $user = User::factory()->create(['role' => 'client']);

    $this->actingAs($user)->get('/admin')->assertForbidden();
});

test('un utente non autenticato non vede la dashboard', function() {
    $this->get('/admin')->assertRedirect('/login');
});
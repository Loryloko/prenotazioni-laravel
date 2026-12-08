<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('la home si apre', function () {
    $this->withoutVite();

    $this->get('/')->assertOk();
});
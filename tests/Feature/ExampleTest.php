<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('propose les projets et la boutique sur la page d\'accueil', function () {
    $this->get('/')
        ->assertSee('href="' . route('portfolio') . '"', false)
        ->assertSee('href="https://shop.ladyboy.studio"', false);
});

it('propose la boutique dans le menu du portfolio', function () {
    $this->get(route('portfolio'))
        ->assertSee('href="https://shop.ladyboy.studio"', false);
});

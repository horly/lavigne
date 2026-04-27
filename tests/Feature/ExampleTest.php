<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response
        ->assertStatus(200)
        ->assertSee('LA VIGNE')
        ->assertSee('Votre cave premium en ligne')
        ->assertSee('Moët &amp; Chandon Brut Impérial', false);
});

test('the admin login page returns a successful response', function () {
    $response = $this->get('/admin/login');

    $response
        ->assertStatus(200)
        ->assertSee('LA VIGNE ADMIN')
        ->assertSee('Connexion Administrateur')
        ->assertSee('Se connecter');
});

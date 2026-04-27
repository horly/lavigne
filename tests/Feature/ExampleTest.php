<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response
        ->assertStatus(200)
        ->assertSee('LA VIGNE')
        ->assertSee('Votre cave premium en ligne')
        ->assertSee('Moët &amp; Chandon Brut Impérial', false)
        ->assertSee('FR')
        ->assertSee('EN');
});

test('the admin login page returns a successful response', function () {
    $response = $this->get('/admin/login');

    $response
        ->assertStatus(200)
        ->assertSee('LA VIGNE ADMIN')
        ->assertSee('Connexion Administrateur')
        ->assertSee('Se connecter')
        ->assertSee('FR')
        ->assertSee('EN');
});

test('the application can switch to english', function () {
    $this->get('/langue/en')->assertRedirect();

    $this->get('/')
        ->assertStatus(200)
        ->assertSee('Your premium online cellar')
        ->assertSee('Explore the catalog');

    $this->get('/admin/login')
        ->assertStatus(200)
        ->assertSee('Administrator Login')
        ->assertSee('Sign in');
});

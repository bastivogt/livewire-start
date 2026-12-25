<?php

use App\Models\User;

test('guests see the theme switcher before login', function () {
    $response = $this->get(route('auth.login'));

    $response->assertOk()
        ->assertSeeInOrder(['aria-label="Toggle dark mode"', '>Login</a>'], false);
});

test('authenticated users see the theme switcher in the navbar', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('todos.index'));

    $response->assertOk()
        ->assertSeeInOrder(['aria-label="Toggle dark mode"', 'Hello, '.$user->name], false);
});

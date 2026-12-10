<?php

use App\Models\User;

it('register a user', function () {
    visit('/register')
        ->fill('name', 'Jane Doe')
        ->fill('email', 'Jane@example.com')
        ->fill('password', '12345678')
        ->press('@register-button')
        ->assertPathIs('/ideas');

    expect(User::count())->toBe(1);
    $this->assertAuthenticated();
});

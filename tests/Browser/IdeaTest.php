<?php

use App\Models\User;

it('shows all ideas', function () {
    // create user
    $this->actingAs($user = User::factory()->create());

    // create idea
    $user->ideas()->create([
        'description' => 'test idea one',
        'state' => 'pending',
    ]);

    visit('/ideas')
        ->assertSee('test idea one');

});
it('shows a single idea', function () {});
it('shows an edit form to update idea', function () {});

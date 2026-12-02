<?php

use App\Models\User;

it('redirects authenticated users from the root to the patient index', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/');

    $response->assertRedirect(route('patients.index', absolute: false));
});

<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

test('users are created with UUID primary keys and active status', function () {
    $user = User::factory()->create();
    $user->refresh();
    $userIdColumn = DB::selectOne(
        'SELECT data_type FROM information_schema.columns WHERE table_schema = current_schema() AND table_name = ? AND column_name = ?',
        ['users', 'id']
    );

    $this->assertModelExists($user);
    expect(Str::isUuid($user->getKey()))->toBeTrue();
    expect($userIdColumn->data_type)->toBe('uuid');
    expect($user->is_active)->toBeTrue();
    expect($user->disabled_at)->toBeNull();
});

test('database sessions persist UUID user identifiers during login', function () {
    $user = User::factory()->create();
    config(['session.driver' => 'database']);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticatedAs($user);
    $this->assertDatabaseHas('sessions', ['user_id' => $user->id]);
});

test('Sanctum authenticates UUID users with personal access tokens', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test-token');

    $response = $this->withToken($token->plainTextToken)->getJson('/api/user');

    $response->assertOk()->assertJsonPath('id', $user->id);
    $this->assertDatabaseHas('personal_access_tokens', [
        'id' => $token->accessToken->id,
        'tokenable_type' => $user->getMorphClass(),
        'tokenable_id' => $user->id,
    ]);
});

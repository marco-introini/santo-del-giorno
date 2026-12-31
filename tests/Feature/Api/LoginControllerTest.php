<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\withToken;

it('allows a user to login with valid credentials', function (): void {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => Hash::make('password'),
    ]);

    $response = postJson('/api/login', [
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'message',
            'code',
            'data' => ['token'],
        ]);
});

it('does not allow login with invalid credentials', function (): void {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => Hash::make('password'),
    ]);

    $response = postJson('/api/login', [
        'email' => 'test@example.com',
        'password' => 'wrong-password',
    ]);

    $response->assertStatus(401)
        ->assertJsonFragment(['message' => 'Credenziali errate']);
});

it('allows a user to logout', function (): void {
    $user = User::factory()->create();
    actingAs($user, 'sanctum');

    $response = postJson('/api/logout');

    $response->assertStatus(200)
        ->assertJsonFragment(['message' => 'Logout OK']);

    expect($user->tokens)->toBeEmpty();
});

it('returns 422 when the login data is invalid', function (array $dati, string $campo): void {
    postJson('/api/login', [...['email' => 'test@example.com', 'password' => 'password'], ...$dati])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors($campo);
})->with([
    'missing email' => [['email' => null], 'email'],
    'malformed email' => [['email' => 'non-una-email'], 'email'],
    'missing password' => [['password' => null], 'password'],
    'short password' => [['password' => '12345'], 'password'],
]);

it('issues a token that works on the API and expires after a month', function (): void {
    $this->freezeSecond();
    $user = User::factory()->create();

    $token = postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->json('data.token');

    expect($user->tokens()->sole()->expires_at->equalTo(now()->addMonth()))->toBeTrue();
    app('auth')->forgetGuards();
    withToken($token)->getJson(route('santo.index'))->assertOk();
});

it('revokes only the tokens of the user who logs out', function (): void {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $otherUser->createToken('other');

    withToken($token)->postJson('/api/logout')->assertOk();

    expect($user->tokens()->count())->toBe(0)
        ->and($otherUser->tokens()->count())->toBe(1);
});

it('returns 401 on logout without a token', function (): void {
    postJson('/api/logout')->assertUnauthorized();
});

it('does not expose sensitive attributes of the current user', function (): void {
    $user = User::factory()->create();
    actingAs($user, 'sanctum');

    getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('email', $user->email)
        ->assertJsonMissingPath('password')
        ->assertJsonMissingPath('remember_token')
        ->assertJsonMissingPath('is_admin');
});

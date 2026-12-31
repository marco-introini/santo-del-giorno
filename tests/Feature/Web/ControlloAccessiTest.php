<?php

use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\withoutVite;

beforeEach(function (): void {
    withoutVite();
});

it('rimanda al login chi non è autenticato', function (string $pannello): void {
    get("/{$pannello}")->assertRedirect("/{$pannello}/login");
})->with(['admin', 'user']);

it('vieta il pannello admin agli utenti normali', function (): void {
    actingAs(User::factory()->create());

    get('/admin')->assertForbidden();
});

it('vieta il pannello utente agli amministratori', function (): void {
    actingAs(User::factory()->admin()->create());

    get('/user')->assertForbidden();
});

it('chiede la verifica email prima di entrare nel pannello utente', function (): void {
    actingAs(User::factory()->unverified()->create());

    get('/user')->assertRedirect(route('filament.user.auth.email-verification.prompt'));
});

it('permette Pulse solo agli amministratori', function (): void {
    expect(User::factory()->admin()->create()->can('viewPulse'))->toBeTrue()
        ->and(User::factory()->create()->can('viewPulse'))->toBeFalse();
});

it('riporta alla home dopo il logout', function (): void {
    actingAs(User::factory()->create());

    post(route('filament.user.auth.logout'))->assertRedirect(route('home'));

    assertGuest();
});

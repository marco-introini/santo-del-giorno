<?php

use App\Models\Fonte;
use App\Models\Santo;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function (): void {
    $user = User::factory()->create();
    actingAs($user);
});

test('vengono tornate le fonti', function (): void {
    $fonte = Fonte::factory()->create();

    $response = get(route('fonte.show', $fonte), ['Accept' => 'application/vnd.api+json']);

    $response->assertStatus(200);
    expect($response->json('data.type'))->toBe('fonte')
        ->and($response->json('data.attributes.nome'))->toBe($fonte->nome)
        ->and($response->json('data.attributes.url'))->toBe($fonte->url);
});

test('vengono tornate le fonti anche senza header json', function (): void {
    $fonte = Fonte::factory()->create();

    $response = get(route('fonte.show', $fonte));

    $response->assertStatus(200);
    expect($response->json('data.type'))->toBe('fonte')
        ->and($response->json('data.attributes.nome'))->toBe($fonte->nome)
        ->and($response->json('data.attributes.url'))->toBe($fonte->url);
});

test('la chiamata a fonti incrementa il contatore delle chiamate', function (): void {
    $fonte = Fonte::factory()->create();

    get(route('fonte.show', $fonte));

    expect(User::query()->first()->api_calls)->toBe(1);
});

test('la chiamata a fonti imposta correttamente il valore last_api_call', function (): void {
    $fonte = Fonte::factory()->create();

    get(route('fonte.show', $fonte));

    expect(User::query()->first()->last_api_call)->not->toBeNull();
});

test('la fonte riporta il numero dei propri santi', function (): void {
    $fonte = Fonte::factory()->create();
    Santo::factory()->count(2)->for($fonte)->create();
    Santo::factory()->create();

    get(route('fonte.show', $fonte))->assertJsonPath('data.attributes.numeroSanti', 2);
});

test('una fonte inesistente torna 404', function (): void {
    get(route('fonte.show', 999))->assertNotFound();
});

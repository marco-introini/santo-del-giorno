<?php

use App\Models\Fonte;
use App\Models\Santo;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function (): void {
    Fonte::factory()->create();
    $user = User::factory()->create();
    actingAs($user);
});

test('un santo viene tornato correttamente', function (): void {
    $santo = Santo::factory()->create();

    $response = get(route('santo.show', $santo->id));

    $response->assertStatus(200);
    expect($response->json('data.type'))->toBe('santo')
        ->and($response->json('data.attributes.nome'))->toBe($santo->nome)
        ->and($response->json('data.attributes.mese'))->toBe($santo->mese)
        ->and($response->json('data.attributes.giorno'))->toBe($santo->giorno);
});

test('viene tornata la lista dei santi', function (): void {
    Santo::factory(10)->create();

    $response = get(route('santo.index'));

    $response->assertStatus(200);
    $response->assertJsonCount(10, 'data');
    foreach (Santo::all() as $santo) {
        $response->assertJsonFragment(['nome' => $santo->nome]);
    }
});

test('un onomastico viene tornato correttamente', function (bool $primario): void {
    $santo = Santo::factory()->onomastico(primario: $primario)->create();

    $response = get(route('santo.findOnomastico', ['nome' => $santo->nome]));

    $response->assertStatus(200);
    expect($response->json('data.0.type'))->toBe('santo')
        ->and($response->json('data.0.attributes.nome'))->toBe($santo->nome)
        ->and($response->json('data.0.attributes.mese'))->toBe($santo->mese)
        ->and($response->json('data.0.attributes.giorno'))->toBe($santo->giorno);
})->with([
    'primario' => true,
    'secondario' => false,
]);

test('santi per data vengono tornati correttamente', function (): void {
    $santo = Santo::factory()->create(['mese' => 1, 'giorno' => 1]);

    $response = get(route('santo.findByDate', ['mese' => 1, 'giorno' => 1]));

    $response->assertStatus(200)
        ->assertJsonFragment(['nome' => $santo->nome]);
});

test('santi per nome vengono tornati correttamente', function (): void {
    $santo = Santo::factory()->create(['nome' => 'San Francesco']);

    $response = get(route('santo.findByName', ['nome' => 'Francesco']));

    $response->assertStatus(200)
        ->assertJsonFragment(['nome' => 'San Francesco']);
});

test('torna un errore se il santo non viene trovato', function (): void {
    $response = get(route('santo.show', 'non-existent-uuid'));

    $response->assertStatus(500)
        ->assertJsonFragment(['message' => 'Santo non trovato']);
});

test('può includere la fonte nella risposta del santo', function (): void {
    $santo = Santo::factory()->create();

    $response = get(route('santo.show', $santo->id).'?include=fonte');

    $response->assertStatus(200);
    expect($response->json('data.relationships.fonte'))->not->toBeNull();
});

test('la fonte viene inclusa nel santo solo se richiesta', function (): void {
    $santo = Santo::factory()->create();

    get(route('santo.show', $santo->id))->assertJsonMissingPath('data.includes.id');
    get(route('santo.show', [$santo->id, 'include' => 'fonte']))->assertJsonPath('data.includes.id', $santo->fonte_id);
});

test('le note compaiono nel dettaglio ma non nella lista', function (): void {
    $santo = Santo::factory()->create(['note' => 'Nota di prova']);

    get(route('santo.show', $santo->id))->assertJsonPath('data.attributes.note', 'Nota di prova');
    get(route('santo.index'))->assertJsonMissingPath('data.0.attributes.note');
});

test('la lista dei santi è paginata a dieci elementi', function (): void {
    Santo::factory(11)->create();

    get(route('santo.index'))->assertJsonCount(10, 'data')->assertJsonPath('meta.total', 11);
    get(route('santo.index', ['page' => 2]))->assertJsonCount(1, 'data');
});

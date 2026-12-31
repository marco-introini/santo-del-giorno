<?php

use App\Models\Fonte;
use App\Models\Santo;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function (): void {
    Fonte::factory()->create();
    $this->user = User::factory()->create();
    actingAs($this->user);
});

test('un santo viene ricercato correttamente per nome', function (): void {
    $santo = Santo::factory()->create();

    $response = get(route('santo.findByName', ['nome' => $santo->nome]));

    $response->assertStatus(200);
    $response->assertJsonFragment(['nome' => $santo->nome]);
});

test('un santo viene ricercato correttamente per data', function (): void {
    $santo = Santo::factory()->create();

    $response = get(route('santo.findByDate', [
        'mese' => $santo->mese,
        'giorno' => $santo->giorno,
    ]), ['accept' => 'application/vnd.api+json']);

    $response->assertStatus(200);
    $response->assertJsonFragment(['nome' => $santo->nome]);
});

test('viene gestito errore se data nun è numerico', function (): void {
    $santo = Santo::factory()->create();

    $response = get(route('santo.findByDate', [
        'mese' => 'SSS',
        'giorno' => $santo->giorno,
    ]), ['accept' => 'application/vnd.api+json']);

    $response->assertStatus(422);
});

test('una chiamata ad api santo incrementa il conto delle chiamate', function (): void {
    $santo = Santo::factory()->create();

    get(route('santo.findByName', ['nome' => $santo->nome]));

    $this->user->refresh();
    expect($this->user->api_calls)->toBe(1);
});

test('la ricerca per data esclude i santi di altri giorni e mesi', function (): void {
    $cercato = Santo::factory()->create(['giorno' => 4, 'mese' => 10]);
    Santo::factory()->create(['giorno' => 5, 'mese' => 10]);
    Santo::factory()->create(['giorno' => 10, 'mese' => 4]);

    get(route('santo.findByDate', ['mese' => 10, 'giorno' => 4]))
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.uuid', $cercato->id);
});

test('una data fuori intervallo torna 422 con il messaggio in italiano', function (int $mese, int $giorno, string $campo, string $messaggio): void {
    get(route('santo.findByDate', ['mese' => $mese, 'giorno' => $giorno]))
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors([$campo => $messaggio]);
})->with([
    'mese 0' => [0, 1, 'mese', 'Il campo mese deve essere compreso tra 1 e 12.'],
    'mese 13' => [13, 1, 'mese', 'Il campo mese deve essere compreso tra 1 e 12.'],
    'giorno 0' => [1, 0, 'giorno', 'Il campo giorno deve essere compreso tra 1 e 31.'],
    'giorno 32' => [1, 32, 'giorno', 'Il campo giorno deve essere compreso tra 1 e 31.'],
]);

test('la ricerca per nome esclude i santi con un altro nome', function (): void {
    $cercato = Santo::factory()->create(['nome' => 'San Francesco']);
    Santo::factory()->create(['nome' => 'Santa Chiara']);

    get(route('santo.findByName', ['nome' => 'Francesco']))
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.uuid', $cercato->id);
});

test('la ricerca per onomastico esclude i non onomastici e gli altri nomi', function (): void {
    $cercato = Santo::factory()->onomastico(primario: true)->create(['nome' => 'San Francesco']);
    Santo::factory()->create(['nome' => 'San Francesco Saverio', 'onomastico' => false, 'onomastico_secondario' => false]);
    Santo::factory()->onomastico(primario: false)->create(['nome' => 'Santa Chiara']);

    get(route('santo.findOnomastico', ['nome' => 'Francesco']))
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.uuid', $cercato->id);
});

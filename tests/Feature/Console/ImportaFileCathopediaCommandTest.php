<?php

use App\Models\Fonte;
use App\Models\Santo;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\artisan;
use function Pest\Laravel\assertDatabaseHas;

test('ogni santo viene importato con la data che lo precede nel file', function (): void {
    Storage::fake('local')->put('santi.txt', "4 ottobre\nSan Francesco,Fondatore;\n11 agosto\nSanta Chiara,Vergine\n");

    artisan('importa:file-cathopedia', ['file' => Storage::disk('local')->path('santi.txt')])->assertSuccessful();

    $fonte = Fonte::query()->sole();
    expect($fonte->nome)->toBe('Cathopedia')
        ->and(Santo::query()->count())->toBe(2);
    assertDatabaseHas(Santo::class, ['nome' => 'San Francesco', 'note' => 'Fondatore', 'giorno' => 4, 'mese' => 10, 'fonte_id' => $fonte->id]);
    assertDatabaseHas(Santo::class, ['nome' => 'Santa Chiara', 'note' => 'Vergine', 'giorno' => 11, 'mese' => 8, 'fonte_id' => $fonte->id]);
});

test('una data non riconosciuta viene segnalata', function (): void {
    Storage::fake('local')->put('santi.txt', "4 brumaio\n");

    artisan('importa:file-cathopedia', ['file' => Storage::disk('local')->path('santi.txt')])
        ->expectsOutputToContain('Non è possibile trasformare la data 4 brumaio');

    expect(Santo::query()->count())->toBe(0);
});

test('un file inesistente viene segnalato e non importa santi', function (): void {
    artisan('importa:file-cathopedia', ['file' => '/file/inesistente.txt'])
        ->expectsOutputToContain('Impossibile aprire il file')
        ->assertFailed();

    expect(Santo::query()->count())->toBe(0);
});

test('il 29 febbraio viene importato correttamente anche in un anno non bisestile', function (): void {
    $this->travelTo('2026-03-10');
    Storage::fake('local')->put('santi.txt', "29 febbraio\nSant'Augusto,Abate\n");

    artisan('importa:file-cathopedia', ['file' => Storage::disk('local')->path('santi.txt')])->assertSuccessful();

    assertDatabaseHas(Santo::class, ['giorno' => 29, 'mese' => 2]);
});

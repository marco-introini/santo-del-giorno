<?php

use App\Models\Fonte;
use App\Models\Santo;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\artisan;

test('i santi vengono importati come onomastici principali', function (): void {
    Storage::fake('local')->put('onomastici.csv', "Francesco;4 ottobre\n");

    artisan('importa:onomastici', ['file' => Storage::disk('local')->path('onomastici.csv')])->assertSuccessful();

    $santo = Santo::query()->sole();
    expect($santo->nome)->toBe('Francesco')
        ->and($santo->giorno)->toBe(4)
        ->and($santo->mese)->toBe(10)
        ->and($santo->onomastico)->toBeTrue()
        ->and($santo->onomastico_secondario)->toBeFalse()
        ->and($santo->fonte->nome)->toBe('Luigi Rignanese');
});

test('i nomi dei mesi vengono convertiti in numero', function (string $nomeMese, int $mese): void {
    Storage::fake('local')->put('onomastici.csv', "Francesco;4 {$nomeMese}\n");

    artisan('importa:onomastici', ['file' => Storage::disk('local')->path('onomastici.csv')]);

    expect(Santo::query()->sole()->mese)->toBe($mese);
})->with([
    ['gennaio', 1], ['febbraio', 2], ['marzo', 3], ['aprile', 4], ['maggio', 5], ['giugno', 6],
    ['luglio', 7], ['agosto', 8], ['settembre', 9], ['ottobre', 10], ['novembre', 11], ['dicembre', 12],
]);

test('una seconda importazione non duplica i dati', function (): void {
    Storage::fake('local')->put('onomastici.csv', "Francesco;4 ottobre\n");
    $file = Storage::disk('local')->path('onomastici.csv');

    artisan('importa:onomastici', ['file' => $file])->run();
    artisan('importa:onomastici', ['file' => $file])->run();

    expect(Santo::query()->count())->toBe(1)
        ->and(Fonte::query()->count())->toBe(1);
});

test('un file inesistente viene segnalato e non importa santi', function (): void {
    artisan('importa:onomastici', ['file' => '/file/inesistente.csv'])
        ->expectsOutputToContain('Impossibile aprire il file')
        ->assertFailed();

    expect(Santo::query()->count())->toBe(0);
});

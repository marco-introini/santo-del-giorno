<?php

use App\Livewire\CercaSantoPerData;
use App\Models\Santo;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->freezeTime();
});

it('renders successfully', function (): void {
    Livewire::test(CercaSantoPerData::class)
        ->assertStatus(200);
});

test('la ricerca torna il santo di oggi', function (): void {
    $santo = Santo::factory()->create([
        'mese' => now()->month,
        'giorno' => now()->day,
    ]);

    Livewire::test(CercaSantoPerData::class)
        ->assertStatus(200)
        ->assertSee($santo->nome)
        ->assertSee($santo->giorno)
        ->assertSee($santo->nome_mese);
});

test('la ricerca torna il santo di un giorno scelto', function (): void {
    $santo = Santo::factory()->create([
        'mese' => now()->month,
        'giorno' => now()->day,
    ]);

    Livewire::test(CercaSantoPerData::class)
        ->set('giorno', $santo->giorno)
        ->set('mese', $santo->mese)
        ->assertStatus(200)
        ->assertSee($santo->nome)
        ->assertSet('giorno', $santo->giorno)
        ->assertSet('mese', $santo->mese);
});

test('la ricerca torna NON il santo di un altro giorno', function (): void {
    $santo = Santo::factory()->create([
        'mese' => 10,
        'giorno' => 20,
    ]);

    Livewire::test(CercaSantoPerData::class)
        ->set('giorno', 21)
        ->set('mese', 11)
        ->assertStatus(200)
        ->assertDontSee($santo->nome)
        ->assertSet('giorno', 21)
        ->assertSet('mese', 11);
});

test('giorno e mese arrivano dalla query string della ricerca rapida', function (): void {
    $santo = Santo::factory()->create(['giorno' => 4, 'mese' => 10]);

    Livewire::withQueryParams(['giorno' => 4, 'mese' => 10])
        ->test(CercaSantoPerData::class)
        ->assertSet('giorno', 4)
        ->assertSet('mese', 10)
        ->assertSee($santo->nome);
});

test('giorno e mese fuori intervallo ripiegano sulla data di oggi', function (): void {
    Livewire::withQueryParams(['giorno' => 40, 'mese' => 13])
        ->test(CercaSantoPerData::class)
        ->assertSet('giorno', now()->day)
        ->assertSet('mese', now()->month);
});

<?php

use App\Livewire\CercaSantoPerNome;
use App\Models\Santo;
use Livewire\Livewire;

test('mostra un santo', function (): void {
    $santo = Santo::factory()->create();

    Livewire::test(CercaSantoPerNome::class)
        ->assertStatus(200)
        ->assertSee($santo->nome)
        ->assertSee($santo->giorno)
        ->assertSee($santo->nome_mese);
});

test('la ricerca torna il santo', function (): void {
    $santo = Santo::factory()->create();

    Livewire::test(CercaSantoPerNome::class)
        ->set('nome', $santo->nome)
        ->assertStatus(200)
        ->assertSee($santo->nome)
        ->assertSee($santo->giorno)
        ->assertSee($santo->nome_mese);
});

test('la ricerca NON torna il santo se la query è diversa', function (): void {
    $santo = Santo::factory()->create();

    Livewire::test(CercaSantoPerNome::class)
        ->set('nome', 'XXX')
        ->assertStatus(200)
        ->assertDontSee($santo->nome);
});

test('la ricerca torna il santo con onomastico primario', function (): void {
    $santo = Santo::factory()->create([
        'onomastico' => true,
        'onomastico_secondario' => false,
    ]);

    Livewire::test(CercaSantoPerNome::class)
        ->set('onomastico', true)
        ->assertStatus(200)
        ->assertSee($santo->nome)
        ->assertSee($santo->giorno)
        ->assertSee($santo->nome_mese);
});

test('la ricerca torna il santo con onomastico secondario', function (): void {
    $santo = Santo::factory()->create([
        'onomastico' => true,
        'onomastico_secondario' => true,
    ]);

    Livewire::test(CercaSantoPerNome::class)
        ->set('onomastico', true)
        ->assertStatus(200)
        ->assertSee($santo->nome)
        ->assertSee($santo->giorno)
        ->assertSee($santo->nome_mese);
});

test('la ricerca non torna il santo senza onomastico se imposto solo onomastico', function (): void {
    $santo = Santo::factory()->create([
        'onomastico' => false,
        'onomastico_secondario' => false,
    ]);

    Livewire::test(CercaSantoPerNome::class)
        ->set('onomastico', true)
        ->assertStatus(200)
        ->assertDontSee($santo->nome);
});

test('il nome arriva dalla query string della ricerca rapida', function (): void {
    $cercato = Santo::factory()->create(['nome' => 'San Francesco di Sales']);
    $altro = Santo::factory()->create(['nome' => 'Santa Chiara']);

    Livewire::withQueryParams(['nome' => 'Francesco'])
        ->test(CercaSantoPerNome::class)
        ->assertSet('nome', 'Francesco')
        ->assertSee($cercato->nome)
        ->assertDontSee($altro->nome);
});

test('il nome dalla query string viene ripulito dagli spazi e accorciato a 100 caratteri', function (): void {
    Livewire::withQueryParams(['nome' => '  Francesco  '])
        ->test(CercaSantoPerNome::class)
        ->assertSet('nome', 'Francesco');

    Livewire::withQueryParams(['nome' => str_repeat('a', 150)])
        ->test(CercaSantoPerNome::class)
        ->assertSet('nome', str_repeat('a', 100));
});

<?php

use App\Models\Santo;
use App\View\Components\SantiDiOggi;

beforeEach(function (): void {
    $this->travelTo(now()->setDate(2026, 12, 15)->setTime(12, 0));
});

it('mostra prima gli onomastici principali, poi i secondari, poi gli altri', function (): void {
    Santo::factory()->create(['nome' => 'Santo Alfa', 'giorno' => 15, 'mese' => 12, 'onomastico' => false, 'onomastico_secondario' => false]);
    Santo::factory()->create(['nome' => 'Santo Beta', 'giorno' => 15, 'mese' => 12, 'onomastico' => false, 'onomastico_secondario' => true]);
    Santo::factory()->create(['nome' => 'Santo Gamma', 'giorno' => 15, 'mese' => 12, 'onomastico' => true, 'onomastico_secondario' => false]);

    $this->component(SantiDiOggi::class)
        ->assertSeeInOrder(['Santo Gamma', 'Santo Beta', 'Santo Alfa']);
});

it('mostra al massimo cinque santi', function (): void {
    Santo::factory()->count(6)->create(['giorno' => 15, 'mese' => 12]);

    expect($this->component(SantiDiOggi::class)->santi)->toHaveCount(5);
});

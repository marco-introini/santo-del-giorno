<?php

use App\Models\Santo;

use function Pest\Laravel\get;
use function Pest\Laravel\withoutVite;

beforeEach(function (): void {
    withoutVite();
    $this->freezeTime();
});

it('returns a successful response', function (): void {
    $response = get('/');

    $response->assertStatus(200);
});

it('shows my github', function (): void {
    $response = get('/');

    expect($response->content())->toContain('marco-introini');
});

it('shows the saints of today', function (): void {
    $diOggi = Santo::factory()->create(['giorno' => now()->day, 'mese' => now()->month]);
    $altroGiorno = Santo::factory()->create(['giorno' => now()->addDays(2)->day, 'mese' => now()->addDays(2)->month]);

    get('/')
        ->assertOk()
        ->assertSee($diOggi->nome)
        ->assertDontSee($altroGiorno->nome);
});

it('shows a message when no saint is registered for today', function (): void {
    get('/')
        ->assertOk()
        ->assertSee('Nessun santo registrato per oggi.');
});

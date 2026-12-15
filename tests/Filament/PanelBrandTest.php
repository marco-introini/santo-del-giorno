<?php

use function Pest\Laravel\get;
use function Pest\Laravel\withoutVite;

beforeEach(function (): void {
    withoutVite();
});

it('mostra il marchio del sito nel login del pannello utente', function (): void {
    get('/user/login')
        ->assertOk()
        ->assertSee('Santo del Giorno')
        ->assertDontSee('>Admin</span>', escape: false);
});

it('mostra il marchio del sito con etichetta Admin nel login del pannello admin', function (): void {
    get('/admin/login')
        ->assertOk()
        ->assertSee('Santo del Giorno')
        ->assertSee('>Admin</span>', escape: false);
});

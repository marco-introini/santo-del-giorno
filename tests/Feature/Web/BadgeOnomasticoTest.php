<?php

use App\Models\Santo;

it('mostra il badge in base al tipo di onomastico', function (bool $principale, bool $secondario, string $badgeAtteso, ?string $badgeAssente): void {
    $santo = Santo::factory()->make([
        'onomastico' => $principale,
        'onomastico_secondario' => $secondario,
    ]);

    $view = $this->blade('<x-badge-onomastico :santo="$santo"/>', ['santo' => $santo]);

    $view->assertSee($badgeAtteso);

    if ($badgeAssente !== null) {
        $view->assertDontSee($badgeAssente);
    }
})->with([
    'principale' => [true, false, 'Onomastico', 'Secondario'],
    'secondario' => [false, true, 'Secondario', 'Onomastico'],
    'entrambi vince il principale' => [true, true, 'Onomastico', 'Secondario'],
]);

it('non mostra badge se il santo non è un onomastico', function (): void {
    $santo = Santo::factory()->make([
        'onomastico' => false,
        'onomastico_secondario' => false,
    ]);

    $this->blade('<x-badge-onomastico :santo="$santo"/>', ['santo' => $santo])
        ->assertDontSee('Onomastico')
        ->assertDontSee('Secondario');
});

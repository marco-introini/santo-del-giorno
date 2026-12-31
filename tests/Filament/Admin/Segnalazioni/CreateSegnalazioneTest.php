<?php

use App\Enums\TipoSegnalazione;
use App\Filament\Admin\Resources\Segnalazioni\Pages\CreateSegnalazione;
use App\Models\Santo;
use App\Models\Segnalazione;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function (): void {
    Filament::setCurrentPanel('admin');
});

it('creates a segnalazione on behalf of a user', function (): void {
    $user = User::factory()->create();
    $santo = Santo::factory()->create();
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test(CreateSegnalazione::class)
        ->fillForm([
            'user_id' => $user->id,
            'santo_id' => $santo->id,
            'tipo_segnalazione' => TipoSegnalazione::DATA_ERRATA->value,
            'testo_segnalazione' => 'Data sbagliata',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect();

    $this->assertDatabaseHas(Segnalazione::class, [
        'user_id' => $user->id,
        'santo_id' => $santo->id,
        'tipo_segnalazione' => 'DATA_ERRATA',
        'testo_segnalazione' => 'Data sbagliata',
    ]);
});

it('requires every field', function (): void {
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test(CreateSegnalazione::class)
        ->call('create')
        ->assertHasFormErrors([
            'user_id' => 'required',
            'santo_id' => 'required',
            'tipo_segnalazione' => 'required',
            'testo_segnalazione' => 'required',
        ]);
});

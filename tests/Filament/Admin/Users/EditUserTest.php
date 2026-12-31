<?php

use App\Filament\Admin\Resources\Users\Pages\EditUser;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

it('can update a user whose email is not verified', function (): void {
    Filament::setCurrentPanel('admin');

    $user = User::factory()->unverified()->create();
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test(EditUser::class, ['record' => $user->getKey()])
        ->assertSee('Non verificata')
        ->fillForm(['name' => 'Nome Aggiornato'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($user->refresh()->name)->toBe('Nome Aggiornato');
});

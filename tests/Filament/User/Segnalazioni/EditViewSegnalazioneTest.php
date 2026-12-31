<?php

use App\Filament\User\Resources\Segnalazioni\Pages\EditSegnalazione;
use App\Filament\User\Resources\Segnalazioni\Pages\ViewSegnalazione;
use App\Filament\User\Resources\Segnalazioni\SegnalazioneResource;
use App\Models\Santo;
use App\Models\Segnalazione;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Livewire\Livewire;

it('disallows editing when segnalazione is evasa', function (): void {
    Filament::setCurrentPanel('user');

    $user = User::factory()->create();
    $santo = Santo::factory()->create();

    $this->actingAs($user);

    $record = Segnalazione::factory()->create([
        'user_id' => $user->id,
        'santo_id' => $santo->id,
        'evasa' => true,
    ]);

    Livewire::test(EditSegnalazione::class, ['record' => $record->getKey()])
        ->assertForbidden();
});

it('allows viewing only when segnalazione is evasa', function (): void {
    Filament::setCurrentPanel('user');

    $user = User::factory()->create();
    $santo = Santo::factory()->create();

    // Create both records and verify that the view page renders for an evasa record
    $this->actingAs($user);

    Segnalazione::factory()->create([
        'user_id' => $user->id,
        'santo_id' => $santo->id,
        'evasa' => false,
    ]);

    $evasa = Segnalazione::factory()->create([
        'user_id' => $user->id,
        'santo_id' => $santo->id,
        'evasa' => true,
    ]);

    Livewire::test(ViewSegnalazione::class, ['record' => $evasa->getKey()])
        ->assertOk();
});

it('allows updating and deleting an own segnalazione that is not evasa', function (): void {
    Filament::setCurrentPanel('user');

    $santo = Santo::factory()->create();
    $this->actingAs(User::factory()->create());
    $record = Segnalazione::factory()->create(['santo_id' => $santo->id, 'evasa' => false]);

    Livewire::test(EditSegnalazione::class, ['record' => $record->getKey()])
        ->fillForm(['testo_segnalazione' => 'Testo corretto'])
        ->call('save')
        ->assertHasNoFormErrors();
    expect($record->refresh()->testo_segnalazione)->toBe('Testo corretto');

    Livewire::test(EditSegnalazione::class, ['record' => $record->getKey()])
        ->callAction(DeleteAction::class);
    $this->assertModelMissing($record);
});

it('disallows deleting when segnalazione is evasa', function (): void {
    $santo = Santo::factory()->create();
    $this->actingAs(User::factory()->create());
    $evasa = Segnalazione::factory()->create(['santo_id' => $santo->id, 'evasa' => true]);

    expect(SegnalazioneResource::canDelete($evasa))->toBeFalse();
});

it('returns 404 for the segnalazione of another user', function (string $page, bool $evasa): void {
    $this->withoutVite();

    $santo = Santo::factory()->create();
    $this->actingAs(User::factory()->create());
    $altrui = Segnalazione::factory()->create(['santo_id' => $santo->id, 'evasa' => $evasa]);

    $this->actingAs(User::factory()->create());

    $this->get("/user/segnalazioni/{$altrui->getKey()}/{$page}")->assertNotFound();
})->with([
    'edit' => ['edit', false],
    'view' => ['view', true],
]);

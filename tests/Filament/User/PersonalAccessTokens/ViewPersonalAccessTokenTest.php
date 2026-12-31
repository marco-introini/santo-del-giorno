<?php

use App\Filament\User\Resources\PersonalAccessTokens\Pages\ViewPersonalAccessToken;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Livewire\Livewire;

it('renders the view token page for own token', function (): void {
    Filament::setCurrentPanel('user');

    $user = User::factory()->create();
    $this->actingAs($user);

    $token = $user->createToken('Viewable')->accessToken; // Sanctum token model

    Livewire::test(ViewPersonalAccessToken::class, ['record' => $token->getKey()])
        ->assertOk();
});

it('returns 404 for the token of another user', function (): void {
    $this->withoutVite();

    $token = User::factory()->create()->createToken('Altrui')->accessToken;
    $this->actingAs(User::factory()->create());

    $this->get("/user/personal-access-tokens/{$token->getKey()}/view")->assertNotFound();
});

it('revokes the own token', function (): void {
    Filament::setCurrentPanel('user');

    $user = User::factory()->create();
    $this->actingAs($user);
    $token = $user->createToken('Da revocare')->accessToken;

    Livewire::test(ViewPersonalAccessToken::class, ['record' => $token->getKey()])
        ->callAction(DeleteAction::class);

    $this->assertModelMissing($token);
});

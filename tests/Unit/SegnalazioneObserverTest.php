<?php

use App\Enums\TipoSegnalazione;
use App\Exceptions\OperazioneNonAmmessaException;
use App\Mail\SegnalazioneCreatedMail;
use App\Models\Santo;
use App\Models\Segnalazione;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

use function Pest\Laravel\actingAs;

test('una segnalazione viene associata correttamente a utente loggato', function (): void {
    $santo = Santo::factory()->create();
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    actingAs($user);
    $segnalazione = Segnalazione::query()->create([
        'user_id' => $otherUser->id,
        'santo_id' => $santo->id,
        'tipo_segnalazione' => fake()->randomElement(TipoSegnalazione::cases()),
        'testo_segnalazione' => fake()->realText(),
    ]);

    expect($segnalazione->user_id)->toBe($user->id);
});

test('una segnalazione non può essere inserita senza essere loggati', function (): void {
    $santo = Santo::factory()->create();
    $user = User::factory()->create();

    $segnalazione = Segnalazione::query()->create([
        'santo_id' => $santo->id,
        'tipo_segnalazione' => fake()->randomElement(TipoSegnalazione::cases()),
        'testo_segnalazione' => fake()->realText(),
    ]);
})->expectException(OperazioneNonAmmessaException::class);

test('una segnalazione viene associata correttamente ad altro utente se fatta da admin', function (): void {
    $santo = Santo::factory()->create();
    $normalUser = User::factory()->create();
    $user = User::factory()->admin()->create();

    actingAs($user);
    $segnalazione = Segnalazione::query()->create([
        'user_id' => $normalUser->id,
        'santo_id' => $santo->id,
        'tipo_segnalazione' => fake()->randomElement(TipoSegnalazione::cases()),
        'testo_segnalazione' => fake()->realText(),
    ]);

    expect($segnalazione->user_id)->toBe($normalUser->id);
});

test('una nuova segnalazione viene notificata via mail solo agli amministratori', function (): void {
    Mail::fake();
    $santo = Santo::factory()->create();
    $user = User::factory()->create();
    $admins = User::factory()->count(2)->admin()->create();

    actingAs($user);
    $segnalazione = Segnalazione::factory()->create(['santo_id' => $santo->id]);

    Mail::assertQueuedCount(2);
    foreach ($admins as $admin) {
        Mail::assertQueued(
            SegnalazioneCreatedMail::class,
            fn (SegnalazioneCreatedMail $mail): bool => $mail->hasTo($admin->email) && $mail->segnalazione->is($segnalazione),
        );
    }
});

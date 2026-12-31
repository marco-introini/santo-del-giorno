<?php

use App\Mail\SegnalazioneCreatedMail;
use App\Models\Santo;
use App\Models\Segnalazione;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('riporta segnalatore, santo e testo rendendo innocuo l\'HTML inserito dall\'utente', function (): void {
    $user = User::factory()->create(['name' => 'Mario <b>Rossi</b>', 'email' => 'mario@example.com']);
    $santo = Santo::factory()->create(['nome' => 'San Francesco']);
    actingAs($user);
    $segnalazione = Segnalazione::factory()->create([
        'santo_id' => $santo->id,
        'testo_segnalazione' => '<script>alert(1)</script>',
    ]);

    $mail = new SegnalazioneCreatedMail($segnalazione);

    $mail->assertHasSubject('Nuova Segnalazione sul Sito');
    $mail->assertSeeInHtml('mario@example.com');
    $mail->assertSeeInHtml('San Francesco');
    $mail->assertSeeInHtml('Mario <b>Rossi</b>');
    $mail->assertDontSeeInHtml('<b>Rossi</b>', false);
    $mail->assertDontSeeInHtml('<script>', false);
});

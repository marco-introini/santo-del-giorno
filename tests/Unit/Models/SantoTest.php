<?php

use App\Models\Santo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

it('has a fonte relationship', function (): void {
    $santo = new Santo;

    expect($santo->fonte())->toBeInstanceOf(BelongsTo::class);
});

it('has a segnalazioni relationship', function (): void {
    $santo = new Santo;

    expect($santo->segnalazioni())->toBeInstanceOf(HasMany::class);
});

it('casts attributes correctly', function (): void {
    $santo = new Santo([
        'onomastico' => 1,
        'onomastico_secondario' => 0,
        'evasa' => '1',
    ]);

    expect($santo->onomastico)->toBeTrue()
        ->and($santo->onomastico_secondario)->toBeFalse()
        ->and($santo->evasa)->toBeTrue();
});

it('exposes the month name in italian', function (): void {
    expect((new Santo(['mese' => 12]))->nome_mese)->toBe('dicembre')
        ->and((new Santo(['mese' => 1]))->nome_mese)->toBe('gennaio');
});

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Override;

class Santo extends Model
{
    use HasFactory;
    use HasUuids;

    #[Override]
    protected $table = 'santi';

    #[Override]
    protected $guarded = [];

    #[Override]
    protected function casts(): array
    {
        return [
            'onomastico' => 'boolean',
            'onomastico_secondario' => 'boolean',
            'evasa' => 'boolean',
        ];
    }

    /**
     * Nome del mese in italiano (es. "dicembre").
     *
     * @return Attribute<string, never>
     */
    protected function nomeMese(): Attribute
    {
        return Attribute::get(
            fn (): string => Carbon::create(month: $this->mese)->locale('it')->translatedFormat('F'),
        );
    }

    /**
     * @return BelongsTo<Fonte, $this>
     */
    public function fonte(): BelongsTo
    {
        return $this->belongsTo(Fonte::class);
    }

    /**
     * @return HasMany<Segnalazione, $this>
     */
    public function segnalazioni(): HasMany
    {
        return $this->hasMany(Segnalazione::class);
    }
}

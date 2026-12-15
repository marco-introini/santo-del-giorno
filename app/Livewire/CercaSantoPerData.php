<?php

namespace App\Livewire;

use App\Models\Santo;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class CercaSantoPerData extends Component
{
    public int $giorno;

    public int $mese;

    public Collection $onomasticiPrimari;

    public Collection $onomasticiSecondari;

    /**
     * Giorno e mese possono arrivare dalla ricerca rapida in home (?giorno=15&mese=12);
     * valori assenti o fuori intervallo ripiegano sulla data di oggi.
     */
    public function mount(): void
    {
        $giorno = request()->integer('giorno');
        $mese = request()->integer('mese');

        $this->giorno = $giorno >= 1 && $giorno <= 31 ? $giorno : now()->day;
        $this->mese = $mese >= 1 && $mese <= 12 ? $mese : now()->month;
    }

    public function render()
    {
        $this->onomasticiPrimari = Santo::query()->where('giorno', $this->giorno)
            ->where('mese', $this->mese)
            ->where('onomastico', true)
            ->get();
        $this->onomasticiSecondari = Santo::query()->where('giorno', $this->giorno)
            ->where('mese', $this->mese)
            ->where('onomastico_secondario', true)
            ->get();

        return view('livewire.cerca-santo-per-data', [
            'santi' => Santo::query()->where('giorno', $this->giorno)->where('mese', $this->mese)->get(),
        ]);
    }
}

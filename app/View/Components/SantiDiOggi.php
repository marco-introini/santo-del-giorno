<?php

namespace App\View\Components;

use App\Models\Santo;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\View\Component;

class SantiDiOggi extends Component
{
    public Carbon $oggi;

    /** @var Collection<int, Santo> */
    public Collection $santi;

    public function __construct(public int $limite = 5)
    {
        $this->oggi = now()->locale('it');

        $this->santi = Santo::query()
            ->where('giorno', $this->oggi->day)
            ->where('mese', $this->oggi->month)
            ->orderByDesc('onomastico')
            ->orderByDesc('onomastico_secondario')
            ->orderBy('nome')
            ->limit($this->limite)
            ->get();
    }

    public function render(): View
    {
        return view('components.santi-di-oggi');
    }
}

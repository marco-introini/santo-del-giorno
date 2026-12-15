@php
    $voci = [
        ['label' => 'Oggi', 'href' => route('home'), 'attiva' => request()->routeIs('home')],
        ['label' => 'Cerca per data', 'href' => route('cerca-per-data'), 'attiva' => request()->routeIs('cerca-per-data')],
        ['label' => 'Cerca per nome', 'href' => route('cerca-per-nome'), 'attiva' => request()->routeIs('cerca-per-nome')],
        ['label' => 'API', 'href' => route('home').'#api', 'attiva' => false],
    ];
@endphp

<header class="sticky top-0 z-10 border-b border-rule bg-paper/95 backdrop-blur">
    <div class="mx-auto max-w-6xl px-6 py-4 flex flex-wrap items-center gap-x-8 gap-y-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-ink">
            <svg class="size-7.5 text-liturgico" viewBox="0 0 30 30" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <rect x="4" y="6" width="22" height="20" rx="3"/>
                <path d="M4 12h22M10 3v6M20 3v6M15 15v8M11.5 18h7"/>
            </svg>
            <span class="font-serif text-[22px] font-semibold tracking-tight">Santo del Giorno</span>
        </a>

        <nav aria-label="Principale" class="flex flex-1 flex-wrap gap-1">
            @foreach($voci as $voce)
                <a href="{{ $voce['href'] }}"
                   @class([
                       'rounded-lg px-3.5 py-2.5',
                       'bg-paper-deep font-semibold text-ink' => $voce['attiva'],
                       'font-medium text-ink-soft hover:text-ink hover:bg-paper-deep/60' => ! $voce['attiva'],
                   ])
                   @if($voce['attiva']) aria-current="page" @endif
                >{{ $voce['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ url('user') }}" class="px-3.5 py-2.5 font-medium text-ink hover:text-liturgico">Area riservata</a>
            <a href="{{ url('user/register') }}" class="rounded-full bg-ink px-4.5 py-2.5 font-semibold text-paper hover:bg-ink-line">Registrati</a>
        </div>
    </div>
</header>

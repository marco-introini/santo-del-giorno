<article aria-label="Santi di oggi"
         class="w-full max-w-md overflow-hidden rounded-[20px] border border-rule bg-white shadow-[0_1px_0_var(--color-rule),0_18px_40px_-24px_rgba(28,27,51,0.35)]">
    <div class="flex items-end gap-4.5 border-b border-dashed border-rule px-7 pt-6 pb-5">
        <div class="font-serif text-8xl leading-[0.85] font-bold text-liturgico">{{ $oggi->day }}</div>
        <div class="pb-1">
            <div class="text-[13px] font-semibold uppercase tracking-[0.12em] text-ink-muted">{{ $oggi->translatedFormat('l') }}</div>
            <div class="font-serif text-[28px] leading-tight font-semibold capitalize">{{ $oggi->translatedFormat('F') }}</div>
        </div>
    </div>

    <ul class="px-7 pt-2 pb-3">
        @forelse($santi as $santo)
            <li class="flex items-center justify-between gap-3 border-b border-paper-deep py-3.5 last:border-b-0">
                <span class="font-serif text-[19px]">{{ $santo->nome }}</span>
                <x-badge-onomastico :santo="$santo"/>
            </li>
        @empty
            <li class="py-3.5 text-ink-muted">Nessun santo registrato per oggi.</li>
        @endforelse
    </ul>

    <div class="flex flex-wrap items-center justify-between gap-3 bg-paper px-7 py-3.5">
        <span class="text-[13px] text-ink-muted">Fonte: Cathopedia</span>
        <a href="{{ route('cerca-per-data') }}" class="text-sm font-semibold text-liturgico hover:text-liturgico-dark">Tutti i santi del giorno →</a>
    </div>
</article>

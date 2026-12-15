<span class="flex items-center gap-2.5 text-ink">
    <svg class="size-7 text-primary-700" viewBox="0 0 30 30" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
        <rect x="4" y="6" width="22" height="20" rx="3"/>
        <path d="M4 12h22M10 3v6M20 3v6M15 15v8M11.5 18h7"/>
    </svg>
    <span class="font-serif text-xl font-semibold tracking-tight">Santo del Giorno</span>
    @if(filled($etichetta ?? null))
        <span class="rounded-full bg-paper-deep px-2 py-0.5 text-xs font-semibold uppercase tracking-wider text-gray-600">{{ $etichetta }}</span>
    @endif
</span>

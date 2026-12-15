<div class="mx-auto max-w-6xl px-6 pt-14 pb-18">

    <h1 class="font-serif text-5xl leading-tight font-semibold tracking-tight">Cerca per nome</h1>
    <p class="mt-3 text-lg text-ink-soft">Scrivi un nome per trovare santi, date e onomastici.</p>

    <div class="mt-8 flex flex-wrap items-center gap-4">
        <label class="relative block flex-[1_1_360px]">
            <span class="sr-only">Nome del santo</span>
            <svg class="absolute top-4 left-4 size-5 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-3.5-3.5"/>
            </svg>
            <input type="search"
                   wire:model="nome"
                   wire:keyup.debounce.250ms="cercaPerNome"
                   placeholder="Es. Francesco"
                   class="h-13 w-full rounded-[14px] border border-rule-strong bg-white pr-4 pl-11.5 text-[17px] text-ink placeholder:text-ink-muted focus:border-ink focus:outline-none focus:ring-2 focus:ring-ink/15">
        </label>

        <label class="inline-flex h-13 cursor-pointer items-center gap-2 rounded-full border border-rule-strong bg-white px-5 font-semibold text-ink has-checked:border-ink has-checked:bg-ink has-checked:text-white has-focus-visible:ring-2 has-focus-visible:ring-ink/30">
            <input type="checkbox" wire:model="onomastico" wire:change="cercaPerNome" class="sr-only">
            Solo onomastici
        </label>
    </div>

    <p class="mt-7 mb-3 text-sm text-ink-muted">
        {{ $santi->total() === 1 ? '1 risultato' : $santi->total().' risultati' }}
    </p>

    <x-tabella-santi :santi="$santi"/>

    <div class="mt-6">
        {{ $santi->links() }}
    </div>

</div>

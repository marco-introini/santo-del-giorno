<div class="mx-auto max-w-6xl px-6 pt-14 pb-18">

    <h1 class="font-serif text-5xl leading-tight font-semibold tracking-tight">Cerca per data</h1>
    <p class="mt-3 text-lg text-ink-soft">Scegli un giorno per vedere i santi e gli onomastici.</p>

    <div class="mt-8 flex flex-wrap items-end gap-4">
        <label class="flex w-28 flex-col gap-2 text-sm font-medium text-ink-soft">
            Giorno
            <select wire:model.live="giorno"
                    class="h-13 rounded-[14px] border border-rule-strong bg-white px-3 text-base text-ink focus:border-ink focus:outline-none focus:ring-2 focus:ring-ink/15">
                @for($i = 1; $i <= 31; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </label>
        <label class="flex w-48 flex-col gap-2 text-sm font-medium text-ink-soft">
            Mese
            <select wire:model.live="mese"
                    class="h-13 rounded-[14px] border border-rule-strong bg-white px-3 text-base text-ink capitalize focus:border-ink focus:outline-none focus:ring-2 focus:ring-ink/15">
                @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}">{{ \Illuminate\Support\Carbon::create(month: $i)->locale('it')->translatedFormat('F') }}</option>
                @endfor
            </select>
        </label>
    </div>

    <p class="mt-7 mb-3 text-sm text-ink-muted">
        {{ $santi->count() === 1 ? '1 risultato' : $santi->count().' risultati' }}
    </p>

    <x-tabella-santi :santi="$santi"/>

</div>

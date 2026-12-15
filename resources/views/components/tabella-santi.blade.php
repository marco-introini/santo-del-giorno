@props([
    /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Santo[] */
    'santi'
])

<div class="overflow-x-auto rounded-2xl border border-rule bg-white">
    <table class="w-full min-w-[640px] border-collapse text-[15px]">
        <thead>
        <tr class="text-left text-[13px] uppercase tracking-wider text-ink-muted">
            <th class="border-b border-rule px-5 py-3.5 font-semibold">Santo</th>
            <th class="border-b border-rule px-5 py-3.5 font-semibold">Data</th>
            <th class="border-b border-rule px-5 py-3.5 font-semibold">Onomastico</th>
            <th class="border-b border-rule px-5 py-3.5 font-semibold">Note</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($santi as $santo)
            <tr wire:key="{{ $santo->id }}" class="[&>td]:border-b [&>td]:border-paper-deep last:[&>td]:border-b-0">
                <td class="px-5 py-4 font-serif text-lg">{{ $santo->nome }}</td>
                <td class="whitespace-nowrap px-5 py-4">
                    <span class="inline-flex items-baseline gap-1.5">
                        <strong class="font-serif text-xl text-liturgico">{{ $santo->giorno }}</strong>
                        {{ $santo->nome_mese }}
                    </span>
                </td>
                <td class="px-5 py-4"><x-badge-onomastico :santo="$santo"/></td>
                <td class="px-5 py-4 text-ink-soft">{{ $santo->note }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-5 py-10 text-center text-ink-muted">Nessun santo trovato.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

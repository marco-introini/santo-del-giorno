@php
    $oggi = now()->locale('it');
    $campo = 'h-12.5 rounded-xl border-0 bg-white px-4 text-base text-ink placeholder:text-ink-muted focus:outline-none focus:ring-2 focus:ring-liturgico';
    $etichetta = 'flex flex-col gap-2 text-sm font-medium text-[#D9D6E8]';
    $bottone = 'h-12.5 rounded-xl bg-liturgico px-6.5 font-semibold text-white hover:bg-liturgico-dark cursor-pointer';
@endphp

<x-template>

    <section class="mx-auto flex max-w-6xl flex-wrap items-center gap-14 px-6 pt-18 pb-14">
        <div class="min-w-0 flex-[999_1_480px]">
            <p class="mb-4 text-[13px] font-semibold uppercase tracking-[0.12em] text-liturgico">Software libero · API gratuite</p>
            <h1 class="font-serif text-5xl leading-[1.05] font-semibold tracking-tight sm:text-6xl">Il santo di ogni giorno, a portata di API.</h1>
            <p class="mt-6 max-w-xl text-lg text-ink-soft sm:text-[19px]">
                Cerca santi e onomastici per data o per nome, oppure integra il calendario in qualunque progetto,
                <strong class="text-ink">anche commerciale</strong>, in modo <strong class="text-ink">completamente gratuito</strong>.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ url('user/register') }}" class="rounded-full bg-liturgico px-5.5 py-3.5 font-semibold text-white hover:bg-liturgico-dark">Ottieni il token gratuito</a>
                <a href="{{ route('cerca-per-nome') }}" class="rounded-full border border-rule-strong px-5.5 py-3.5 font-semibold text-ink hover:border-ink">Cerca un santo</a>
            </div>
        </div>

        <div class="flex min-w-0 flex-[1_1_360px] justify-center">
            <x-santi-di-oggi/>
        </div>
    </section>

    <section aria-label="Ricerca rapida" class="mx-auto max-w-6xl px-6 pb-18">
        <div class="flex flex-wrap gap-x-10 gap-y-6 rounded-[20px] bg-ink p-7">
            <form action="{{ route('cerca-per-nome') }}" method="GET" class="flex min-w-0 flex-[3_1_320px] flex-wrap items-end gap-3">
                <label class="{{ $etichetta }} min-w-0 flex-[1_1_220px]">
                    Nome del santo
                    <input type="search" name="nome" placeholder="Es. Francesco, Chiara, Giuseppe…" class="{{ $campo }}">
                </label>
                <button type="submit" class="{{ $bottone }}">Cerca</button>
            </form>

            <form action="{{ route('cerca-per-data') }}" method="GET" class="flex min-w-0 flex-[2_1_300px] flex-wrap items-end gap-3">
                <label class="{{ $etichetta }} w-24">
                    Giorno
                    <select name="giorno" class="{{ $campo }}">
                        @for($i = 1; $i <= 31; $i++)
                            <option value="{{ $i }}" @selected($i === $oggi->day)>{{ $i }}</option>
                        @endfor
                    </select>
                </label>
                <label class="{{ $etichetta }} min-w-0 flex-1">
                    Mese
                    <select name="mese" class="{{ $campo }} capitalize">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected($i === $oggi->month)>{{ \Illuminate\Support\Carbon::create(month: $i)->locale('it')->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                </label>
                <button type="submit" class="{{ $bottone }}">Vai</button>
            </form>
        </div>
    </section>

    <section id="api" class="scroll-mt-24 border-y border-rule bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap gap-14 px-6 py-18">
            <div class="min-w-0 flex-[1_1_380px]">
                <p class="mb-3 text-[13px] font-semibold uppercase tracking-[0.12em] text-liturgico">Per sviluppatori</p>
                <h2 class="font-serif text-4xl leading-tight font-semibold">Tre passi e sei operativo</h2>
                <ol class="mt-8 flex flex-col gap-6">
                    @foreach([
                        ['Registrati gratis', "L'email serve solo a monitorare gli accessi e non verrà mai ceduta."],
                        ['Copia il tuo token', "Dall'area riservata, alla voce Profilo, o con l'API di login."],
                        ['Chiama gli endpoint', 'Elenco, dettaglio, ricerca per data e per nome. Risposte in JSON.'],
                    ] as [$titolo, $descrizione])
                        <li class="flex gap-4">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full border border-rule-strong font-serif font-semibold">{{ $loop->iteration }}</span>
                            <div>
                                <strong>{{ $titolo }}</strong>
                                <div class="text-ink-soft">{{ $descrizione }}</div>
                            </div>
                        </li>
                    @endforeach
                </ol>
                <a href="#documentazione" class="mt-8 inline-block font-semibold text-liturgico hover:text-liturgico-dark">Leggi la documentazione completa →</a>
            </div>

            <div class="min-w-0 flex-[1_1_460px] overflow-hidden rounded-2xl bg-ink">
                <div class="border-b border-ink-line px-4 py-3 text-[13px]">
                    <span class="rounded-md bg-ink-line px-3 py-1.5 font-medium text-white">Ricerca per data</span>
                </div>
                <pre class="overflow-x-auto p-6 font-mono text-sm leading-[1.7] text-[#E8E6F3]"><span class="text-[#F2A58E]">GET</span> /api/v1/santo/data/{{ $oggi->month }}/{{ $oggi->day }}
<span class="text-[#A9A6C2]">Accept:</span> application/json
<span class="text-[#A9A6C2]">Authorization:</span> Bearer &lt;token&gt;</pre>
            </div>
        </div>
    </section>

    <section id="documentazione" class="scroll-mt-24 mx-auto max-w-3xl px-6 py-18">
        <article class="prose prose-lg max-w-none prose-headings:font-serif prose-headings:font-semibold prose-headings:text-ink prose-a:text-liturgico prose-strong:text-ink prose-pre:bg-ink prose-pre:text-[#E8E6F3] prose-code:font-mono">
            {!! (new \League\CommonMark\CommonMarkConverter())->convert(file_get_contents(base_path('documentazione.md'))) !!}
        </article>
    </section>

</x-template>

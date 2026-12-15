@props([
    /** @var \App\Models\Santo */
    'santo'
])

@if($santo->onomastico)
    <span class="shrink-0 rounded-full bg-[#E3F1EA] px-2.5 py-1 text-xs font-semibold text-[#1D5B3E]">Onomastico</span>
@elseif($santo->onomastico_secondario)
    <span class="shrink-0 rounded-full bg-[#FBEFD6] px-2.5 py-1 text-xs font-semibold text-[#7A4E07]">Secondario</span>
@endif

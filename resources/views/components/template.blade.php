@props([
    'title' => 'Santo del Giorno'
])

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$title}}</title>
    <link rel="icon" type="image/x-icon" href="/images/logo_icon.png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:400,600,700|inter:400,500,600|jetbrains-mono:400&display=swap" rel="stylesheet"/>
    @vite('resources/css/app.css')

    <x-analytics/>

</head>
<body class="min-h-screen flex flex-col bg-paper font-sans text-ink antialiased leading-relaxed">

<x-navbar/>

<main class="grow">

    {{$slot}}

</main>

<footer class="border-t border-rule">
    <div class="mx-auto max-w-6xl px-6 pt-10 pb-14 flex flex-wrap justify-between gap-4 text-sm text-ink-muted">
        <div>
            Dati tratti da
            <x-link href="https://it.cathopedia.org/wiki/Cathopedia:Pagina_principale">Cathopedia</x-link>,
            la Wikipedia cattolica.
        </div>
        <div class="flex flex-wrap gap-5">
            <span>&copy; <x-link href="https://marcointroini.it">Marco Introini</x-link>, 2025 · Open Source</span>
            <x-link href="https://github.com/marco-introini/santo-del-giorno">Codice sorgente</x-link>
        </div>
    </div>
</footer>

@fluxScripts
</body>
</html>

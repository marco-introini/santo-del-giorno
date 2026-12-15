@props([
    'href' => '#'
])

<a href="{{$href}}" {{ $attributes->class('text-liturgico underline-offset-4 hover:underline hover:text-liturgico-dark') }}>{{$slot}}</a>

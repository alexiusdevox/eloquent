@props([
    'variant' => 'primary',  // primary | secondary | danger
    'size' => 'md',          // md | lg
    'href' => null,          // se valorizzato rende un <a>
])

@php
    $classes = collect([
        'btn',
        $variant === 'secondary' ? 'secondary' : null,
        $variant === 'danger' ? 'danger' : null,
        $size === 'lg' ? 'lg' : null,
    ])->filter()->implode(' ');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif

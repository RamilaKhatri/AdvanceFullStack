@props(['name' => ''])

@php
    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<span {{ $attributes->merge(['class' => 'avatar']) }}>{{ strtoupper($initials ?: '?') }}</span>

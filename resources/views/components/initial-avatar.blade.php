@props(['name' => ''])

@php
    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<span {{ $attributes->merge(['class' => 'grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-gray-900 text-2xl font-extrabold tracking-wide text-white']) }}>{{ strtoupper($initials ?: '?') }}</span>

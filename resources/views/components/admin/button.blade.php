{{-- Admin button. variant: primary (default) or secondary. Gives an <a> when href is set. --}}
@props(['href' => null, 'variant' => 'primary'])

@php
    $classes = 'inline-flex items-center rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700 '
        . ($variant === 'primary'
            ? 'bg-indigo-900 text-white hover:bg-indigo-800'
            : 'border border-slate-300 bg-white text-slate-800 hover:bg-slate-50');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>{{ $slot }}</button>
@endif

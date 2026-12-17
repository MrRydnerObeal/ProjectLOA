{{-- White card. Give it href to make the whole card a link: <x-info-card title="College" href="..." eyebrow="Level">Text</x-info-card> --}}
@props(['title', 'href' => null, 'eyebrow' => null])

@php
    $classes = 'group block rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition';
    if ($href) {
        $classes .= ' hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md focus-visible:outline-2 focus-visible:outline-indigo-700';
    }
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
@else
    <div {{ $attributes->merge(['class' => $classes]) }}>
@endif
        @if ($eyebrow)
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">{{ $eyebrow }}</p>
        @endif
        <h3 class="mt-1 text-lg font-semibold text-slate-900 group-hover:text-indigo-900">{{ $title }}</h3>
        @if ($slot->isNotEmpty())
            <div class="mt-2 text-sm text-slate-600">{{ $slot }}</div>
        @endif
        @if ($href)
            <p class="mt-4 text-sm font-semibold text-indigo-800">Learn more <span aria-hidden="true">&rarr;</span></p>
        @endif
@if ($href)
    </a>
@else
    </div>
@endif

{{-- Reusable gallery card for the Campus Life Gallery editorial grid. --}}
@props([
    'item',
    'index' => 0,
])

@php
    $size = $item['size'] ?? 'small';
    $spanClasses = match ($size) {
        'featured' => 'min-[480px]:col-span-2 lg:col-span-6 lg:row-span-2 aspect-[4/3] min-[480px]:aspect-[16/10] lg:aspect-auto lg:h-full',
        'medium' => 'lg:col-span-6 lg:row-span-1 aspect-[4/3] lg:aspect-auto lg:h-full',
        default => 'lg:col-span-4 lg:row-span-1 aspect-[4/3] lg:aspect-auto lg:h-full',
    };
    $label = $item['label'] ?? ('IMAGE ' . ($index + 1));
    $hasSrc = !empty($item['src']);
@endphp

<figure
    data-gallery-item
    data-category="{{ $item['category'] }}"
    data-src="{{ $item['src'] ?? '' }}"
    data-label="{{ $label }}"
    data-caption="{{ $item['caption'] }}"
    data-alt="{{ $item['alt'] ?? $item['caption'] }}"
    class="gallery-item {{ $spanClasses }} relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
>
    <button
        type="button"
        data-gallery-trigger
        aria-label="Open {{ $item['caption'] }} ({{ $item['category'] }})"
        class="peer group relative block size-full cursor-pointer overflow-hidden text-left focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-700"
    >
        @if ($hasSrc)
            <img
                src="{{ $item['src'] }}"
                alt="{{ $item['alt'] ?? $item['caption'] }}"
                loading="lazy"
                decoding="async"
                class="size-full object-cover object-center transition-transform duration-500 ease-out motion-safe:group-hover:scale-105"
            >
        @else
            <span
                aria-hidden="true"
                class="flex size-full items-center justify-center bg-white transition-transform duration-500 ease-out motion-safe:group-hover:scale-105"
            >
                <span class="text-sm font-semibold tracking-[0.2em] text-slate-400 uppercase sm:text-base">
                    {{ $label }}
                </span>
            </span>
        @endif
    </button>

    {{-- Subtle dark overlay + caption/category reveal on hover & focus (always visible on mobile touch) --}}
    <figcaption class="pointer-events-none absolute inset-0 flex flex-col justify-end bg-linear-to-t from-indigo-950/90 via-indigo-950/45 to-indigo-950/10 p-4 transition-opacity duration-300 sm:p-5 sm:opacity-0 sm:peer-hover:opacity-100 sm:peer-focus-visible:opacity-100">
        <span class="text-[0.6875rem] font-semibold uppercase tracking-[0.14em] text-amber-300">
            {{ $item['category'] }}
        </span>
        <span class="mt-1 text-sm font-semibold leading-snug text-white sm:text-base">
            {{ $item['caption'] }}
        </span>
    </figcaption>
</figure>

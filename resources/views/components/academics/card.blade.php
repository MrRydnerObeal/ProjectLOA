{{--
    Card for Academics listing pages. With href the whole card is a link.
    <x-academics.card title="..." eyebrow="..." href="...">Text</x-academics.card>
--}}
@props(['title', 'href' => null, 'eyebrow' => null, 'level' => 3])

@php
    $classes = 'group flex h-full flex-col border border-slate-200 border-t-[3px] border-t-amber-400 bg-white p-6 transition sm:p-7';
    if ($href) {
        $classes .= ' hover:border-slate-300 hover:shadow-[0_8px_24px_-12px_rgba(30,27,75,0.25)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
    }
@endphp

<{{ $href ? 'a' : 'div' }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => $classes]) }}>
    @if ($eyebrow)
        <p class="text-xs font-semibold tracking-[0.12em] text-amber-700 uppercase">{{ $eyebrow }}</p>
    @endif
    <h{{ $level }} class="mt-2 font-display text-2xl leading-tight font-semibold text-indigo-950">{{ $title }}</h{{ $level }}>
    @if ($slot->isNotEmpty())
        <div class="mt-3 text-slate-600">{{ $slot }}</div>
    @endif
    @if ($href)
        <p class="mt-auto inline-flex items-center gap-2 pt-6 text-sm font-semibold text-indigo-800">
            Learn more
            <x-academics.icon name="arrow" class="size-4 transition-transform group-hover:translate-x-1 motion-reduce:transition-none" />
        </p>
    @endif
</{{ $href ? 'a' : 'div' }}>

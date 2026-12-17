{{-- Heading for a page section: <x-section-title eyebrow="Academics" title="Our Programs" intro="..." /> --}}
@props(['title', 'eyebrow' => null, 'intro' => null])

<div {{ $attributes->merge(['class' => 'max-w-2xl']) }}>
    @if ($eyebrow)
        <p class="text-sm font-semibold uppercase tracking-wider text-amber-700">{{ $eyebrow }}</p>
    @endif
    <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $title }}</h2>
    @if ($intro)
        <p class="mt-3 text-slate-600">{{ $intro }}</p>
    @endif
</div>

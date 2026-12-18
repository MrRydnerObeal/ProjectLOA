{{--
    Social media page for an Academics page.
    name     - page name, exactly as given
    url      - link target; leave out when the department gave no link (then it shows as plain text, not a link)
    showUrl  - also print the URL (when the department's content lists it)
    urlLabel - optional text printed before the URL, e.g. "Facebook link:"
--}}
@props(['name', 'url' => null, 'showUrl' => false, 'urlLabel' => null])

@php
    $box = 'flex max-w-2xl items-center gap-4 border border-slate-200 bg-white p-4 sm:p-5';
@endphp

@if ($url)
    <a href="{{ $url }}" target="_blank" rel="noopener"
        class="group {{ $box }} transition-colors hover:border-indigo-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
        <span class="grid size-11 shrink-0 place-items-center rounded-sm bg-[#1877f2] text-white">
            <x-academics.icon name="facebook" class="size-6" />
        </span>
        <span class="min-w-0 flex-1">
            <span class="block font-semibold text-indigo-950 group-hover:underline group-hover:decoration-amber-400 group-hover:underline-offset-4">{{ $name }}</span>
            @if ($showUrl)
                <span class="mt-1 block text-sm text-slate-600 [overflow-wrap:anywhere]">
                    @if ($urlLabel)<span class="block text-xs font-medium text-slate-500">{{ $urlLabel }}</span>@endif
                    {{ $url }}
                </span>
            @endif
        </span>
        <x-academics.icon name="external" class="size-5 shrink-0 text-slate-400 transition-colors group-hover:text-indigo-800" />
        <span class="sr-only">(opens in a new tab)</span>
    </a>
@else
    {{-- No link supplied: same block, but nothing suggests it can be clicked, and no platform logo is assumed. --}}
    <div class="{{ $box }}">
        <span class="grid size-11 shrink-0 place-items-center rounded-sm bg-indigo-950 text-amber-300">
            <x-academics.icon name="social" class="size-5" />
        </span>
        <p class="min-w-0 flex-1 font-semibold text-indigo-950">{{ $name }}</p>
    </div>
@endif

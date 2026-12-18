{{--
    Page shell shared by every Academics department/college page, so they stay consistent.
    <x-academics.department title="..." :sections="['vision' => 'VISION', ...]" logo> ...sections... </x-academics.department>
    sections - id => heading, listed in the "On this page" index (desktop)
    cta      - show the shared "Ready to join" box (default true)
--}}
@props(['title', 'intro' => null, 'sections' => [], 'logo' => false, 'cta' => true])

<x-academics.hero :title="$title" :intro="$intro" :logo="$logo" />

<div class="bg-stone-50">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:py-16 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-[13rem_1fr] lg:gap-16">
            @if ($sections)
                <nav aria-label="On this page" class="hidden lg:block">
                    <div class="sticky top-28">
                        <p class="text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase">On this page</p>
                        <ul class="mt-4 border-l border-slate-300">
                            @foreach ($sections as $id => $label)
                                <li>
                                    <a href="#{{ $id }}"
                                        class="-ml-px block border-l-2 border-transparent py-1.5 pl-4 text-sm text-slate-600 transition-colors hover:border-amber-400 hover:text-indigo-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">{{ $label }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </nav>
            @endif

            <div class="min-w-0 space-y-14 sm:space-y-16 {{ $sections ? '' : 'lg:col-span-2' }}">
                {{ $slot }}
            </div>
        </div>

        @if ($cta)
            @include('pages.academics._apply-cta')
        @endif
    </div>
</div>

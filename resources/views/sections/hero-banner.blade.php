{{-- Home hero. Sample text for now; later PageController passes $hero from the Homepage CMS. --}}
@php
    $hero = $hero ?? [
        'eyebrow' => 'Welcome to',
        'title' => 'Lyceum of Alabang',
        'text' => 'Write a short welcome message or the school tagline here.',
    ];
@endphp

<section class="relative isolate overflow-hidden bg-indigo-950 text-white">
    <img src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 -z-10 size-full object-cover">
    <div class="absolute inset-0 -z-10 bg-linear-to-r from-indigo-950 via-indigo-950/85 to-indigo-950/30"></div>

    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-20 sm:py-28 lg:grid-cols-[1fr_auto]">
        <div class="max-w-2xl">
            <p class="font-semibold uppercase tracking-widest text-amber-300">{{ $hero['eyebrow'] }}</p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight sm:text-6xl">{{ $hero['title'] }}</h1>
            <p class="mt-5 text-lg text-indigo-100">{{ $hero['text'] }}</p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('admissions.procedures') }}"
                    class="rounded-md bg-amber-400 px-5 py-3 font-semibold text-indigo-950 transition-colors hover:bg-amber-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300">
                    Apply Now
                </a>
                <a href="{{ route('admissions.offerings') }}"
                    class="rounded-md border border-white/40 px-5 py-3 font-semibold text-white transition-colors hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    View Programs
                </a>
            </div>
        </div>

        <img src="{{ asset('images/loa-logo.png') }}" alt="Lyceum of Alabang seal"
            class="hidden size-64 rounded-full shadow-2xl ring-4 ring-white/20 lg:block">
    </div>
</section>

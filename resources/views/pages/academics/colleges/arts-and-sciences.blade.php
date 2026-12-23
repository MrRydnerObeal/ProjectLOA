@extends('layouts.app')

@section('title', 'College of Arts and Sciences - Lyceum of Alabang')

@php
    // Page content: resources/data/colleges/arts-and-sciences.php
    extract(require resource_path('data/colleges/arts-and-sciences.php'));
@endphp

@push('head')
    <link href="https://fonts.bunny.net/css?family=crimson-pro:500,600,700" rel="stylesheet">
@endpush

{{-- Layout only: every word below comes from the data file above or from the original page headings. --}}
@section('content')
    @php
        $images = 'images/Academics/COLLEGE%20OF%20ARTS%20AND%20SCIENCES%20PICTURES/';
        $dean = $contacts[0];
        $sections = require resource_path('data/cas-sections.php');
        $focusRing = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
    @endphp

    {{-- Banner --}}
    <section data-banner class="relative isolate overflow-hidden bg-indigo-950 text-white">
        <img data-banner-photo src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[center_70%]">
        <div class="absolute inset-0 -z-10 bg-indigo-950/80"></div>
        @include('pages.academics.colleges.arts-and-sciences._banner-art')

        <div class="mx-auto flex max-w-7xl items-start justify-between gap-5 px-4 sm:gap-10 sm:px-6 lg:px-8">
            <div class="min-w-0 flex-1 pt-10 pb-12 sm:pt-14 sm:pb-16">
                <nav data-banner-crumb aria-label="Breadcrumb" class="text-xs font-medium tracking-[0.14em] text-indigo-200 uppercase">
                    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        <li><a href="{{ route('home') }}" class="underline-offset-4 hover:text-white hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">Home</a></li>
                        <li aria-hidden="true" class="text-indigo-300/70">/</li>
                        <li>Academics</li>
                    </ol>
                </nav>
                <h1 data-banner-title class="mt-8 font-display text-[1.75rem] leading-[1.08] font-semibold text-balance sm:text-[2.5rem] lg:text-5xl xl:text-[3.25rem]">COLLEGE OF ARTS AND SCIENCES</h1>
                <div data-banner-rule class="mt-8 h-[3px] w-16 bg-amber-400"></div>
            </div>

            {{-- College emblem, hung from the top edge. The frame trims the file's transparent margin. --}}
            <div data-pennant class="relative aspect-[795/1325] w-24 shrink-0 overflow-hidden sm:w-36 lg:w-40">
                <div data-pennant-roll class="absolute inset-0">
                    <img src="{{ asset($images . 'banner%20of%20College%20of%20Arts%20and%20Science.png') }}" alt="College of Arts and Sciences emblem" width="1078" height="1459"
                        class="absolute top-[-3.7%] left-[-18%] h-auto w-[135.6%] max-w-none">
                </div>
            </div>
        </div>
    </section>
    @include('pages.academics.colleges.arts-and-sciences._banner-motion')

    {{-- Page index: desktop only and always in view, as before. It sits under the 68px sticky site header. --}}
    <nav aria-label="On this page" class="sticky top-[68px] z-30 hidden border-b border-slate-200 bg-white lg:block">
        <div class="mx-auto flex max-w-7xl items-center gap-8 px-8">
            <p class="text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase">On this page</p>
            <ul class="flex gap-7">
                @foreach ($sections as $id => $label)
                    <li><a href="#{{ $id }}" class="block border-b-2 border-transparent py-4 text-sm text-slate-600 transition-colors hover:border-amber-400 hover:text-indigo-950 {{ $focusRing }}">{{ $label }}</a></li>
                @endforeach
            </ul>
            {{-- Wide screens only: the same link is in the Programs section for every size. --}}
            @foreach ($programs as $program)
                <a href="{{ route('academics.program', $program['slug']) }}" class="ml-auto hidden items-center gap-2 py-4 text-sm font-semibold text-indigo-800 underline-offset-4 hover:underline xl:inline-flex {{ $focusRing }}">
                    {{ $program['name'] }}
                    <x-academics.icon name="arrow" class="size-4 shrink-0 text-amber-700" />
                </a>
            @endforeach
        </div>
    </nav>

    {{-- Dean, vision and mission, students --}}
    <div class="bg-[#fbfaf5]">
        <div class="mx-auto grid max-w-7xl gap-x-10 gap-y-12 px-4 pt-12 sm:px-6 sm:pt-16 md:grid-cols-[12rem_minmax(0,1fr)] md:grid-rows-[auto_1fr] lg:grid-cols-[13rem_minmax(0,1fr)_13rem] lg:grid-rows-1 lg:px-8 xl:grid-cols-[16rem_minmax(0,1fr)_19rem] xl:gap-x-12">
            <figure class="text-center lg:sticky lg:top-40 lg:self-start">
                <div class="mx-auto w-52 rounded-full border border-[#b8924a] p-1.5 md:w-full">
                    <div class="aspect-square overflow-hidden rounded-full">
                        <img src="{{ asset($images . 'DR.%20LOIS%20EUNICE%20JEMIMA%20LOPEZ.png') }}" alt="" width="1230" height="1278" class="size-full scale-[1.03] object-cover">
                    </div>
                </div>
                <figcaption class="mt-5">
                    <p class="leading-snug font-semibold tracking-wide text-balance text-indigo-950">{{ $dean['name'] }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ $dean['role'] }}</p>
                </figcaption>
            </figure>

            <div class="relative isolate space-y-12 sm:space-y-14 md:row-span-2 md:pb-16 lg:row-span-1 lg:pb-20">
                <img src="{{ asset($images . 'TRIDENT.png') }}" alt="" width="1024" height="1024"
                    class="pointer-events-none absolute top-1/2 left-1/2 -z-10 h-auto w-full max-w-[40rem] -translate-x-1/2 -translate-y-1/2 opacity-15">

                <h2 class="mb-7 text-sm font-semibold tracking-[0.14em] text-amber-700">DEPARTMENT VISION &amp; MISSION</h2>

                @foreach (['vision' => $vision, 'mission' => $mission] as $id => $lines)
                    <section id="{{ $id }}" aria-labelledby="{{ $id }}-title" class="scroll-mt-6 lg:scroll-mt-16">
                        @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => $id, 'title' => $sections[$id]])
                        <ul class="mt-6 space-y-4">
                            @foreach ($lines as $line)
                                <li class="flex gap-4 text-[1.0625rem] leading-relaxed text-slate-800">
                                    <span class="mt-[0.8em] h-0.5 w-4 shrink-0 bg-[#b8924a]" aria-hidden="true"></span>
                                    <span class="text-pretty">{{ $line }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>

            {{-- The frame trims the file's transparent sides so the students stand on the section's lower edge. --}}
            <div class="relative mx-auto aspect-[580/1290] w-48 self-end overflow-hidden md:w-full">
                <img src="{{ asset($images . 'Official%20Faily%20Uniform%20Guide%20for%20PSychology.png') }}" alt="Two students in the official school uniform" width="1208" height="1302"
                    class="absolute top-0 left-[-57.9%] h-auto w-[208.3%] max-w-none">
            </div>
        </div>
    </div>

    {{-- Contact details, social media page, programs --}}
    <div class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
            <div class="grid gap-x-14 gap-y-14 lg:grid-cols-2">
                <section id="contact" aria-labelledby="contact-title" class="min-w-0 scroll-mt-6 lg:scroll-mt-16">
                    @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => 'contact', 'title' => $sections['contact']])
                    {{-- One contact only, so the shared directory uses a single full-width column here. --}}
                    <div class="mt-8 [&>ul]:grid-cols-1!">
                        <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc" />
                    </div>
                </section>

                <section id="social" aria-labelledby="social-title" class="min-w-0 scroll-mt-6 lg:scroll-mt-16">
                    @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => 'social', 'title' => $sections['social']])
                    <div class="mt-8">
                        <x-academics.social :name="$social['name']" :url="$social['url']" />
                    </div>
                </section>
            </div>

            <section id="programs" aria-labelledby="programs-title" class="mt-16 scroll-mt-6 lg:scroll-mt-16 sm:mt-20">
                @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => 'programs', 'title' => $sections['programs']])
                @foreach ($programs as $program)
                    <article class="mt-8 border border-slate-200">
                        <div class="flex flex-wrap items-center justify-between gap-x-8 gap-y-3 bg-indigo-950 px-5 py-5 text-white sm:px-8">
                            <h3 class="font-display text-2xl leading-tight font-semibold sm:text-[1.75rem]">{{ $program['name'] }}</h3>
                            <a href="{{ route('academics.program', $program['slug']) }}" class="inline-flex items-center gap-2 py-1 text-sm font-semibold text-amber-300 underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300">
                                View program page
                                <x-academics.icon name="arrow" class="size-4 shrink-0" />
                            </a>
                        </div>
                        <div class="grid divide-y divide-slate-200 lg:grid-cols-[2fr_3fr] lg:divide-x lg:divide-y-0">
                            @foreach ([
                                ['Program Educational Objectives (PEOs)', $program['peoIntro'], $program['peos']],
                                ['Program Intended Learning Outcomes (PILOs)', $program['piloIntro'], $program['pilos']],
                            ] as [$heading, $intro, $items])
                                <div class="px-5 py-7 sm:px-8 sm:py-9">
                                    <h4 class="text-lg leading-snug font-semibold text-indigo-950">{{ $heading }}</h4>
                                    <p class="mt-2 text-slate-600">{{ $intro }}</p>
                                    <ol class="mt-6 space-y-4">
                                        @foreach ($items as $item)
                                            <li class="flex gap-3 text-slate-800">
                                                <span class="w-7 shrink-0 font-display text-xl leading-[1.625rem] font-semibold text-amber-700">{{ $loop->iteration }})</span>
                                                <span class="leading-relaxed">{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </section>

            @include('pages.academics._apply-cta')
        </div>
    </div>
@endsection

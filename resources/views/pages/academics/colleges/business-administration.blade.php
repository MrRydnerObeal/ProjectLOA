@extends('layouts.app')

@section('title', 'College of Business Administration - Lyceum of Alabang')

@php
    // Page content: resources/data/colleges/business-administration.php
    extract(require resource_path('data/colleges/business-administration.php'));
@endphp

@push('head')
    <link href="https://fonts.bunny.net/css?family=crimson-pro:500,600,700" rel="stylesheet">
@endpush

{{-- Same layout as the College of Arts and Sciences page. The official wording comes from the data file above. --}}
@section('content')
    @php
        $images = 'images/Academics/COLLEGE%20OF%20BUSINESS%20MANAGEMENT/';
        $banner = $images . 'College%20of%20Business%20Administration%20banner.png';
        $sections = ['vision' => 'VISION', 'mission' => 'MISSION', 'contact' => 'CONTACT DETAILS', 'social' => 'SOCIAL MEDIA PAGE', 'programs' => 'PROGRAMS'];
        $focusRing = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';

        // Same order as $contacts: file, width, height, zoom. The dean's photo has a slightly uneven
        // transparent edge, so it is zoomed a little more to keep that edge outside the round frame.
        $portraits = [
            ['DR.%20ROLLY%20MENDOZA.png', 985, 1024, 'scale-[1.05]'],
            ['MS.%20MA.%20MARLA%20B.%20MALANOG.png', 1024, 1024, 'scale-[1.04]'],
        ];
    @endphp

    {{-- Banner --}}
    <section data-banner class="relative isolate overflow-hidden bg-indigo-950 text-white">
        <img data-banner-photo src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[center_70%]">
        <div class="absolute inset-0 -z-10 bg-indigo-950/80"></div>
        {{-- Decorative line art, as on the Arts and Sciences banner but with the symbols from this college's seal:
             briefcase, globe, rising chart, light bulb, target, necktie, report (no text, hidden from screen readers). --}}
        <div data-banner-art aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 hidden text-indigo-200/20 xl:block">
            <svg viewBox="0 0 340 300" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" class="absolute -left-24 top-0 hidden min-[1440px]:block h-full w-auto">
                <path d="M60 -12l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(60 50)" d="M-22-10H22V18H-22ZM-8-10V-16H8V-10M-22 2H-4M4 2H22M-4-2H4V6H-4Z" />
                <path d="M167.4 -12l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path d="M113.7 81l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(113.7 143)" d="M-22 0A22 22 0 1 0 22 0A22 22 0 1 0-22 0M-22 0H22M0-22C-11-12-11 12 0 22C11 12 11-12 0-22M-18-11H18M-18 11H18" />
                <path d="M60 174l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(60 236)" d="M-24 22H24M-24 22V-24M-17 12-6 0 4 7 20-12M12-12H20V-4" />
                <path d="M167.4 174l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
            </svg>
            <svg viewBox="0 0 340 300" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" class="absolute top-0 h-full w-auto right-[max(13rem,calc(50%-27rem))]">
                <path d="M90 -12l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(90 50)" d="M-8 14H8M-6 20H6M-8 14C-8 6-16 2-16-7A16 16 0 0 1 16-7C16 2 8 6 8 14M0 14V2M-5-3 0 2 5-3" />
                <path d="M197.4 -12l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(197.4 50)" d="M-20 2A20 20 0 1 0 20 2A20 20 0 1 0-20 2M-12 2A12 12 0 1 0 12 2A12 12 0 1 0-12 2M-4 2A4 4 0 1 0 4 2A4 4 0 1 0-4 2M0 2 20-18M20-18V-25M20-18H27" />
                <path d="M143.7 81l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(143.7 143)" d="M-6-22H6L3-14H-3ZM-3-14-9 13 0 23 9 13 3-14" />
                <path d="M251.1 81l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path d="M197.4 174l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(197.4 236)" d="M-15-21H5L13-13V21H-15ZM5-21V-13H13M-9-11H-1M-9-4H1M-9 3H-3M-5 10A7 7 0 1 0 9 10A7 7 0 1 0-5 10M7 15 13 21" />
            </svg>
        </div>

        <div class="mx-auto flex max-w-7xl items-start justify-between gap-5 px-4 sm:gap-10 sm:px-6 lg:px-8">
            <div class="min-w-0 flex-1 pt-10 pb-12 sm:pt-14 sm:pb-16">
                <nav data-banner-crumb aria-label="Breadcrumb" class="text-xs font-medium tracking-[0.14em] text-indigo-200 uppercase">
                    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        <li><a href="{{ route('home') }}" class="underline-offset-4 hover:text-white hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">Home</a></li>
                        <li aria-hidden="true" class="text-indigo-300/70">/</li>
                        <li>Academics</li>
                    </ol>
                </nav>
                <h1 data-banner-title class="mt-8 font-display text-[1.75rem] leading-[1.08] font-semibold text-balance sm:text-[2.5rem] lg:text-5xl xl:text-[3.25rem]">COLLEGE OF BUSINESS ADMINISTRATION</h1>
                <div data-banner-rule class="mt-8 h-[3px] w-16 bg-amber-400"></div>
            </div>

            {{-- College pennant, hung from the top edge. The frame trims the file's empty margin and follows the
                 pennant's outline, which also hides the stray marks left beside it in the file. --}}
            <div data-pennant class="relative aspect-[610/1062] w-24 shrink-0 overflow-hidden [clip-path:polygon(0_0,100%_0,100%_71.4%,50%_100%,0_71.4%)] sm:w-36 lg:w-40">
                <div data-pennant-roll class="absolute inset-0">
                    <img src="{{ asset($banner) }}" alt="College of Business Administration emblem" width="832" height="1248"
                        class="absolute top-[-8.57%] left-[-14.1%] h-auto w-[136.39%] max-w-none">
                </div>
            </div>
        </div>
    </section>
    @include('pages.academics.colleges.arts-and-sciences._banner-motion')

    {{-- Page index: desktop only and always in view. It sits under the 68px sticky site header. --}}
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

    {{-- Personnel, vision and mission, students --}}
    <div class="bg-[#fbfaf5]">
        <div class="mx-auto grid max-w-7xl gap-x-10 gap-y-12 px-4 pt-12 sm:px-6 sm:pt-16 md:grid-cols-[minmax(0,1fr)_15rem] lg:grid-cols-[12rem_minmax(0,1fr)_15rem] lg:px-8 xl:grid-cols-[14rem_minmax(0,1fr)_21rem] xl:gap-x-12">
            <div class="grid grid-cols-2 gap-x-5 gap-y-10 sm:mx-auto sm:w-full sm:max-w-lg sm:gap-x-12 md:col-span-2 lg:col-span-1 lg:max-w-none lg:grid-cols-1 lg:content-start lg:pb-20">
                @foreach ($portraits as [$file, $width, $height, $zoom])
                    <figure class="text-center">
                        <div class="mx-auto w-full max-w-56 rounded-full border border-[#b8924a] p-1.5">
                            <div class="aspect-square overflow-hidden rounded-full">
                                <img src="{{ asset($images . $file) }}" alt="" width="{{ $width }}" height="{{ $height }}" class="size-full object-cover {{ $zoom }}">
                            </div>
                        </div>
                        <figcaption class="mt-4">
                            <p class="text-sm leading-snug font-semibold tracking-wide text-balance text-indigo-950 sm:text-base">{{ $contacts[$loop->index]['name'] }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $contacts[$loop->index]['role'] }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            <div class="relative isolate md:pb-16 lg:pb-20">
                {{-- Watermark: the round seal cut out of the pennant file (seal centre 391,740, radius 206 of 832×1248). --}}
                <div aria-hidden="true" class="pointer-events-none absolute top-1/2 left-1/2 -z-10 aspect-square w-full max-w-[34rem] -translate-x-1/2 -translate-y-1/2 overflow-hidden rounded-full opacity-[0.06]">
                    <img src="{{ asset($banner) }}" alt="" width="832" height="1248" class="absolute top-[-129.6%] left-[-44.9%] h-auto w-[201.94%] max-w-none">
                </div>

                <h2 class="text-sm font-semibold tracking-[0.14em] text-amber-700">DEPARTMENT VISION &amp; MISSION</h2>

                @foreach (['vision' => $vision, 'mission' => $mission] as $id => $statement)
                    <section id="{{ $id }}" aria-labelledby="{{ $id }}-title" class="scroll-mt-6 lg:scroll-mt-16 {{ $loop->first ? 'mt-7' : 'mt-12 sm:mt-14' }}">
                        @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => $id, 'title' => $sections[$id]])
                        <p class="mt-6 flex gap-4 text-[1.0625rem] leading-relaxed text-slate-800 xl:text-[1.1875rem] xl:leading-[1.75]">
                            <span class="mt-[0.8em] h-0.5 w-4 shrink-0 bg-[#b8924a]" aria-hidden="true"></span>
                            <span class="text-pretty">{{ $statement }}</span>
                        </p>
                    </section>
                @endforeach
            </div>

            {{-- The frame trims the file's empty sides so the students stand on the section's lower edge. --}}
            <div class="relative mx-auto aspect-[616/1098] w-60 self-end overflow-hidden md:w-full">
                <img src="{{ asset($images . 'Business%20Administration%20Unifrom.png') }}" alt="Two Business Administration students in business attire" width="864" height="1152"
                    class="absolute top-[-3.28%] left-[-24.03%] h-auto w-[140.26%] max-w-none">
            </div>
        </div>
    </div>

    {{-- Contact details, social media page, programs --}}
    <div class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
            <div class="grid gap-x-14 gap-y-14 lg:grid-cols-2">
                <section id="contact" aria-labelledby="contact-title" class="min-w-0 scroll-mt-6 lg:scroll-mt-16">
                    @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => 'contact', 'title' => $sections['contact']])
                    {{-- Two contacts, so the shared directory stays at two columns here. --}}
                    <div class="mt-8 xl:[&>ul]:grid-cols-2!">
                        <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc" />
                    </div>
                </section>

                <section id="social" aria-labelledby="social-title" class="min-w-0 scroll-mt-6 lg:scroll-mt-16">
                    @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => 'social', 'title' => $sections['social']])
                    <div class="mt-8">
                        {{-- Facebook page. No link was supplied yet, so the box is not clickable. Once there is one, replace
                             this block with <x-academics.social :name="$social['name']" :url="..." />. --}}
                        <div class="flex max-w-2xl items-center gap-4 border border-slate-200 bg-white p-4 sm:p-5">
                            <span class="grid size-11 shrink-0 place-items-center rounded-sm bg-[#1877f2] text-white">
                                <x-academics.icon name="facebook" class="size-6" />
                                <span class="sr-only">Facebook</span>
                            </span>
                            <p class="min-w-0 flex-1 font-semibold text-indigo-950">{{ $social['name'] }}</p>
                        </div>
                    </div>
                </section>
            </div>

            <section id="programs" aria-labelledby="programs-title" class="mt-16 scroll-mt-6 sm:mt-20 lg:scroll-mt-16">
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
                        {{-- One row per list (the PEOs, then one PILO list per major): heading and intro beside the list. --}}
                        <div class="divide-y divide-slate-200">
                            @foreach ($program['parts'] as $part)
                                <div class="grid gap-x-12 gap-y-6 px-5 py-7 sm:px-8 sm:py-9 lg:grid-cols-[2fr_3fr]">
                                    <div>
                                        <h4 class="text-lg leading-snug font-semibold text-indigo-950">{{ $part['heading'] }}</h4>
                                        <p class="mt-2 text-slate-600 lg:border-l-2 lg:border-amber-400 lg:pl-4 lg:mt-3">{{ $part['intro'] }}</p>
                                    </div>
                                    {{-- Plain markers: the supplied lists carry no numbers. --}}
                                    <ul class="space-y-4">
                                        @foreach ($part['items'] as $item)
                                            <li class="flex gap-4 text-slate-800">
                                                <span class="mt-[0.7em] h-[3px] w-4 shrink-0 bg-amber-400" aria-hidden="true"></span>
                                                <span class="leading-relaxed">{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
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

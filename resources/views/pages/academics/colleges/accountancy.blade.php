@extends('layouts.app')

@section('title', 'College of Accountancy - Lyceum of Alabang')

@php
    // Page content: resources/data/colleges/accountancy.php
    extract(require resource_path('data/colleges/accountancy.php'));
@endphp

@push('head')
    <link href="https://fonts.bunny.net/css?family=crimson-pro:500,600,700" rel="stylesheet">
@endpush

{{-- Same layout as the College of Arts and Sciences page. The official wording comes from the data file above. --}}
@section('content')
    @php
        $images = 'images/Academics/COLLEGE%20OF%20ACCOUNTANCY%20PICTURES/';
        $sections = ['vision' => 'VISION', 'mission' => 'MISSION', 'contact' => 'CONTACT DETAILS', 'social' => 'SOCIAL MEDIA PAGE', 'programs' => 'PROGRAMS'];
        $focusRing = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';

        // Same order as $contacts. The two file names are swapped: the school confirmed that the man with
        // glasses is Atty. Titan (Dean) and the man in the cream barong is Mr. Ramirez (Program Chair).
        $portraits = ['MR.%20CESAR%20V.%20RAMIREZ.png', 'ATTY%20JOHN%20TITAN.png'];
    @endphp

    {{-- Banner --}}
    <section class="relative isolate overflow-hidden bg-indigo-950 text-white">
        <img src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[center_70%]">
        <div class="absolute inset-0 -z-10 bg-indigo-950/80"></div>
        {{-- Decorative line art, as on the Arts and Sciences banner but with accountancy symbols (no text, hidden from screen readers). --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 hidden text-indigo-200/20 xl:block">
            <svg viewBox="0 0 340 300" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" class="absolute -left-24 top-0 hidden min-[1440px]:block h-full w-auto">
                <path d="M60 -12l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(60 50)" d="M-20-14A20 7 0 1 0 20-14A20 7 0 1 0-20-14M-20-14V-2C-20 7 20 7 20-2V-14M-20-2V10C-20 19 20 19 20 10V-2" />
                <path d="M167.4 -12l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path d="M113.7 81l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(113.7 143)" d="M-24 22H24M-18 22V6H-10V22M-4 22V-4H4V22M10 22V-14H18V22M-20-6-6-16 2-12 16-24" />
                <path d="M60 174l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(60 236)" d="M0-22V22M-12 22H12M-22-14H22M-22-14-30 6H-14ZM22-14 14 6H30ZM-30 6C-28 13-16 13-14 6M14 6C16 13 28 13 30 6" />
                <path d="M167.4 174l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
            </svg>
            <svg viewBox="0 0 340 300" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" class="absolute top-0 h-full w-auto right-[max(13rem,calc(50%-27rem))]">
                <path d="M90 -12l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(90 50)" d="M-16-24H16V24H-16ZM-10-18H10V-8H-10ZM-9 0H-7M-1 0H1M7 0H9M-9 8H-7M-1 8H1M7 8H9M-9 16H-7M-1 16H1M7 16H9" />
                <path d="M197.4 -12l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(197.4 50)" d="M-24 22H24M-18 22V6H-10V22M-4 22V-4H4V22M10 22V-14H18V22M-20-6-6-16 2-12 16-24" />
                <path d="M143.7 81l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(143.7 143)" d="M0-22V22M-12 22H12M-22-14H22M-22-14-30 6H-14ZM22-14 14 6H30ZM-30 6C-28 13-16 13-14 6M14 6C16 13 28 13 30 6" />
                <path d="M251.1 81l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path d="M197.4 174l53.7 31v62l-53.7 31l-53.7-31v-62Z" />
                <path transform="translate(197.4 236)" d="M-20-14A20 7 0 1 0 20-14A20 7 0 1 0-20-14M-20-14V-2C-20 7 20 7 20-2V-14M-20-2V10C-20 19 20 19 20 10V-2" />
            </svg>
        </div>

        <div class="mx-auto flex max-w-7xl items-start justify-between gap-5 px-4 sm:gap-10 sm:px-6 lg:px-8">
            <div class="min-w-0 flex-1 pt-10 pb-12 sm:pt-14 sm:pb-16">
                <nav aria-label="Breadcrumb" class="text-xs font-medium tracking-[0.14em] text-indigo-200 uppercase">
                    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        <li><a href="{{ route('home') }}" class="underline-offset-4 hover:text-white hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">Home</a></li>
                        <li aria-hidden="true" class="text-indigo-300/70">/</li>
                        <li>Academics</li>
                    </ol>
                </nav>
                <h1 class="mt-8 font-display text-[1.75rem] leading-[1.08] font-semibold text-balance sm:text-[2.5rem] lg:text-5xl xl:text-[3.25rem]">COLLEGE OF ACCOUNTANCY</h1>
                <div class="mt-8 h-[3px] w-16 bg-amber-400"></div>
            </div>

            {{-- College emblem, hung from the top edge. The frame trims the file's empty margin and follows the pennant's outline. --}}
            <div class="relative aspect-[522/908] w-24 shrink-0 overflow-hidden [clip-path:polygon(0_0,100%_0,100%_71.6%,50%_100%,0_71.6%)] sm:w-36 lg:w-40">
                <img src="{{ asset($images . 'BANNER%20of%20College%20of%20Accountancy.png') }}" alt="College of Accountancy emblem" width="926" height="1088"
                    class="absolute top-[-12.9%] left-[-58.2%] h-auto w-[177.4%] max-w-none">
            </div>
        </div>
    </section>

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
                @foreach ($portraits as $portrait)
                    <figure class="text-center">
                        <div class="mx-auto w-full max-w-56 rounded-full border border-[#b8924a] p-1.5">
                            <div class="aspect-square overflow-hidden rounded-full">
                                <img src="{{ asset($images . $portrait) }}" alt="" width="1024" height="1024" class="size-full scale-[1.04] object-cover">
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
                {{-- Watermark. The clip follows the shield's outline so stray specks around it in the file do not show. --}}
                <img src="{{ asset($images . 'COLLEGE%20OF%20ACCOUNTANCY%20LOGO.png') }}" alt="" width="1024" height="1024"
                    class="pointer-events-none absolute top-1/2 left-1/2 -z-10 h-auto w-full max-w-[36rem] -translate-x-1/2 -translate-y-1/2 opacity-10 [clip-path:polygon(30.5%_4.4%,69.5%_4.4%,72%_12%,78%_18%,86.3%_20.6%,86.3%_32.5%,96.5%_32.5%,96.5%_49.5%,86.3%_49.5%,86.3%_77%,82%_85%,72%_89.5%,60%_93%,50%_99.3%,40%_93%,28%_89.5%,18%_85%,13.7%_77%,13.7%_49.5%,3.5%_49.5%,3.5%_32.5%,13.7%_32.5%,13.7%_20.6%,22%_18%,28%_12%)]">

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
            <div class="relative mx-auto aspect-[590/1086] w-60 self-end overflow-hidden md:w-full">
                <img src="{{ asset($images . 'PICTURE%20COLLEGE%20OF%20ACCOUNTANCY.png') }}" alt="Two Accountancy students in business attire" width="864" height="1152"
                    class="absolute top-[-4.6%] left-[-25.4%] h-auto w-[146.4%] max-w-none">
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
                        {{-- Same block as <x-academics.social>, with the Facebook icon. No link was supplied, so it is not clickable. --}}
                        <div class="flex max-w-2xl items-center gap-4 border border-slate-200 bg-white p-4 sm:p-5">
                            <span class="grid size-11 shrink-0 place-items-center rounded-sm bg-[#1877f2] text-white">
                                <x-academics.icon name="facebook" class="size-6" />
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
                        <div class="grid divide-y divide-slate-200 lg:grid-cols-[2fr_3fr] lg:divide-x lg:divide-y-0">
                            @foreach ([
                                ['Program Educational Objectives (PEOs)', $program['peoIntro'], $program['peos']],
                                ['Program Intended Learning Outcomes (PILOs)', $program['piloIntro'], $program['pilos']],
                            ] as [$heading, $intro, $items])
                                <div class="px-5 py-7 sm:px-8 sm:py-9">
                                    <h4 class="text-lg leading-snug font-semibold text-indigo-950">{{ $heading }}</h4>
                                    <p class="mt-2 text-slate-600">{{ $intro }}</p>
                                    {{-- Plain markers: the supplied lists carry no numbers. --}}
                                    <ul class="mt-6 space-y-4">
                                        @foreach ($items as $item)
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

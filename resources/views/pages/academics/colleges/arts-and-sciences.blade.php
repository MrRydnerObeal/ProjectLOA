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
        $programImages = $programs[0]['images'] ?? [];
        $secondaryContact = $contacts[1] ?? null;
        $sidebarCrest = 'images/Academics/Colleges and Departments/PYSCHOLOGY LOGO.png';
    @endphp

    {{-- Banner --}}
    <section id="top" class="relative isolate overflow-hidden bg-indigo-950 text-white">
        <img src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[center_70%]">
        <div class="absolute inset-0 -z-10 bg-indigo-950/80"></div>
        @include('pages.academics.colleges.arts-and-sciences._banner-art')

        <div class="mx-auto flex max-w-7xl items-start justify-between gap-5 px-4 sm:gap-10 sm:px-6 lg:px-8">
            <div class="min-w-0 flex-1 pt-10 pb-12 sm:pt-14 sm:pb-16">
                <nav aria-label="Breadcrumb" class="text-xs font-medium tracking-[0.14em] text-indigo-200 uppercase">
                    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        <li><a href="{{ route('home') }}" class="underline-offset-4 hover:text-white hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">Home</a></li>
                        <li aria-hidden="true" class="text-indigo-300/70">/</li>
                        <li>Academics</li>
                    </ol>
                </nav>
                <h1 class="mt-8 font-display text-[1.75rem] leading-[1.08] font-semibold text-balance sm:text-[2.5rem] lg:text-5xl xl:text-[3.25rem]">COLLEGE OF ARTS AND SCIENCES</h1>
                <div class="mt-8 h-[3px] w-16 bg-amber-400"></div>
            </div>

            {{-- College emblem, hung from the top edge. The frame trims the file's transparent margin. --}}
            <div class="relative aspect-[795/1325] w-24 shrink-0 overflow-hidden sm:w-36 lg:w-40">
                <img src="{{ asset($images . 'banner%20of%20College%20of%20Arts%20and%20Science.png') }}" alt="College of Arts and Sciences emblem" width="1078" height="1459"
                    class="absolute top-[-3.7%] left-[-18%] h-auto w-[135.6%] max-w-none">
            </div>
        </div>
    </section>

    <nav aria-label="On this page" class="sticky top-[82px] z-30 border-b border-slate-200 bg-white shadow-sm lg:top-[68px]">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-3 sm:px-6 lg:flex-row lg:items-center lg:gap-8 lg:px-8">
            <div class="flex min-w-0 items-center gap-5">
                <p class="shrink-0 text-[0.65rem] font-semibold tracking-[0.14em] text-amber-700 uppercase">On this page</p>
                <ul class="flex min-w-0 gap-5 overflow-x-auto whitespace-nowrap">
                @foreach ($sections as $id => $label)
                        <li>
                            <a href="#{{ $id }}" data-college-section-link data-section-id="{{ $id }}"
                                @if ($loop->first) aria-current="location" @endif
                                class="block border-b-2 py-2 text-xs font-medium transition-colors hover:border-amber-400 hover:text-indigo-950 sm:text-sm {{ $loop->first ? 'border-amber-400 text-amber-700' : 'border-transparent text-slate-600' }} {{ $focusRing }}">
                                {{ $label }}
                            </a>
                        </li>
                @endforeach
                </ul>
            </div>
            <label class="flex shrink-0 items-center gap-2 text-sm text-slate-600 lg:ml-auto">
                <span class="sr-only">Choose a program</span>
                <select data-college-program-filter class="min-h-10 max-w-full border border-slate-300 bg-white px-3 text-sm font-medium text-indigo-950 {{ $focusRing }}">
                    <option value="all">All programs</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program['slug'] }}">{{ $program['name'] }}</option>
                    @endforeach
                </select>
            </label>
        </div>
    </nav>

    <div class="bg-[#fbfaf5]">
        <div class="mx-auto grid max-w-7xl gap-8 px-6 pt-12 pb-14 sm:pt-16 lg:grid-cols-[230px_minmax(0,1fr)_320px] lg:gap-12 lg:px-10 xl:grid-cols-[250px_minmax(0,1.15fr)_420px] xl:gap-14">
            <aside aria-label="College personnel" class="min-w-0 space-y-6 text-center lg:sticky lg:top-28 lg:self-start">
                <figure>
                    <div class="mx-auto w-52 rounded-full border border-[#b8924a] p-1.5 lg:w-full">
                        <div class="aspect-square overflow-hidden rounded-full bg-slate-200">
                            <img src="{{ asset($images . 'DR.%20LOIS%20EUNICE%20JEMIMA%20LOPEZ.png') }}" alt="Portrait of {{ $dean['name'] }}" width="1230" height="1278" class="size-full scale-[1.03] object-cover object-top">
                        </div>
                    </div>
                    <figcaption class="mt-5">
                        <p class="leading-snug font-semibold tracking-wide text-balance text-indigo-950">{{ $dean['name'] }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $dean['role'] }}</p>
                    </figcaption>
                </figure>

                @if ($secondaryContact)
                    <section class="border-t border-slate-200 pt-6">
                        <p class="leading-snug font-semibold tracking-wide text-balance text-indigo-950">{{ $secondaryContact['name'] }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $secondaryContact['role'] }}</p>
                    </section>
                @endif
            </aside>

            <div class="relative isolate min-w-0">
                @if (! empty($programImages['watermark']))
                    <img src="{{ asset($programImages['watermark']) }}" alt="" width="1024" height="1024"
                    class="pointer-events-none absolute top-1/2 left-1/2 -z-10 h-auto w-full max-w-[40rem] -translate-x-1/2 -translate-y-1/2 opacity-15">
                @endif

                @foreach (['vision' => $vision, 'mission' => $mission] as $id => $statement)
                    <section id="{{ $id }}" aria-labelledby="{{ $id }}-title" class="min-w-0 scroll-mt-40 {{ $loop->first ? '' : 'mt-12 lg:mt-16' }}">
                        <div class="flex items-center gap-3">
                            <h2 id="{{ $id }}-title" class="font-display text-[1.6rem] leading-none font-semibold tracking-wide text-indigo-950 sm:text-[1.9rem]">{{ $sections[$id] }}</h2>
                            <span class="ml-2 h-px min-w-6 flex-1 bg-[#b8924a]/50" aria-hidden="true"></span>
                        </div>
                        <ul class="mt-6 space-y-4">
                            @foreach ((array) $statement as $line)
                                <li class="flex gap-4 text-[1.0625rem] leading-relaxed text-slate-800">
                                    <span class="mt-[0.8em] h-0.5 w-4 shrink-0 bg-[#b8924a]" aria-hidden="true"></span>
                                    <span class="text-pretty">{{ $line }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>

            @if (! empty($programImages['students']))
                <figure class="mx-auto flex min-h-[580px] w-full min-w-0 items-end justify-center self-end overflow-visible lg:mx-0 lg:h-[680px] lg:min-h-0 lg:w-[calc(100%_+_30px)] lg:max-w-[350px] lg:justify-start xl:h-[760px] xl:max-w-[450px]">
                    <img src="{{ asset($programImages['students']) }}" alt="Two students in the official school uniform" width="1208" height="1302" class="h-[580px] w-full object-contain object-bottom lg:h-full xl:origin-bottom-right xl:scale-110">
                </figure>
            @endif
        </div>
    </div>

    <div class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
            <div class="grid gap-x-14 gap-y-14 lg:grid-cols-2">
                <section id="contact" aria-labelledby="contact-title" class="min-w-0 scroll-mt-40">
                    @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => 'contact', 'title' => $sections['contact']])
                    <div class="mt-8 [&>ul]:grid-cols-1!">
                        <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc" />
                    </div>
                </section>

                <section id="social" aria-labelledby="social-title" class="min-w-0 scroll-mt-40">
                    @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => 'social', 'title' => $sections['social']])
                    <div class="mt-8">
                        <x-academics.social :name="$social['name']" :url="$social['url']" />
                    </div>
                </section>
            </div>

            <section id="programs" aria-labelledby="programs-title" class="mt-16 scroll-mt-40 sm:mt-20">
                @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => 'programs', 'title' => $sections['programs']])
                <p data-college-program-status aria-live="polite" class="mt-3 text-sm text-slate-600">Showing all {{ count($programs) }} programs.</p>

                <div class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_18rem] xl:gap-12">
                    <div class="space-y-8">
                        @foreach ($programs as $program)
                            <article id="program-{{ $program['slug'] }}" data-college-program-card data-program-slug="{{ $program['slug'] }}" class="border border-slate-200 bg-white">
                                <div class="flex flex-wrap items-center justify-between gap-x-8 gap-y-3 bg-indigo-950 px-5 py-5 text-white sm:px-8">
                                    <h3 class="font-display text-2xl leading-tight font-semibold sm:text-[1.75rem]">{{ $program['name'] }}</h3>
                                    <a href="{{ route('academics.program', $program['slug']) }}" class="inline-flex items-center gap-2 py-1 text-sm font-semibold text-amber-300 underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300">
                                        View program page
                                        <x-academics.icon name="arrow" class="size-4 shrink-0" />
                                    </a>
                                </div>
                                <div class="grid divide-y divide-slate-200 lg:grid-cols-[2fr_3fr] lg:divide-x lg:divide-y-0">
                                    <div class="px-5 py-7 sm:px-8 sm:py-9">
                                        <h4 class="text-lg leading-snug font-semibold text-indigo-950">Program Educational Objectives (PEOs)</h4>
                                        <p class="mt-2 text-slate-600">{{ $program['peoIntro'] }}</p>
                                        <ul class="mt-6 space-y-4">
                                            @foreach ($program['peos'] as $item)
                                                <li class="flex gap-3 text-slate-800">
                                                    <span class="mt-[0.7em] h-0.5 w-4 shrink-0 bg-amber-400" aria-hidden="true"></span>
                                                    <span class="leading-relaxed">{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="px-5 py-7 sm:px-8 sm:py-9">
                                        <h4 class="text-lg leading-snug font-semibold text-indigo-950">Program Intended Learning Outcomes (PILOs)</h4>
                                        <p class="mt-2 text-slate-600">{{ $program['piloIntro'] }}</p>
                                        <ol class="mt-6 space-y-4">
                                            @foreach ($program['pilos'] as $item)
                                                <li class="flex gap-3 text-slate-800">
                                                    <span class="w-7 shrink-0 font-display text-xl leading-[1.625rem] font-semibold text-amber-700">{{ $loop->iteration }})</span>
                                                    <span class="leading-relaxed">{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ol>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <aside aria-label="College quick information" class="space-y-5 lg:sticky lg:top-40">
                        <div class="border border-slate-200 bg-[#fbfaf5] p-5 text-center">
                            <div class="mx-auto grid size-32 place-items-center rounded-full border border-[#b8924a] bg-white p-3">
                                <img src="{{ asset($sidebarCrest) }}" alt="College of Arts and Sciences crest" width="1024" height="1024" class="size-full object-contain">
                            </div>
                            <h3 class="mt-4 font-display text-lg font-semibold text-indigo-950">College of Arts and Sciences</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ count($programs) }} undergraduate programs</p>
                            <a href="#top" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-indigo-800 underline decoration-indigo-200 underline-offset-4 hover:decoration-amber-400 {{ $focusRing }}">
                                Back to top
                                <x-academics.icon name="arrow" class="size-4 -rotate-90" />
                            </a>
                        </div>
                        <div class="border border-slate-200 bg-white p-5">
                            <h3 class="text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase">Dean</h3>
                            <p class="mt-2 font-semibold text-indigo-950">{{ $dean['name'] }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $dean['role'] }}</p>
                            <a href="#contact" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-indigo-800 underline decoration-indigo-200 underline-offset-4 hover:decoration-amber-400 {{ $focusRing }}">
                                Contact the Dean
                                <x-academics.icon name="arrow" class="size-4" />
                            </a>
                        </div>
                        @if ($secondaryContact)
                            <div class="border border-slate-200 bg-white p-5">
                                <h3 class="text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase">{{ $secondaryContact['role'] }}</h3>
                                <p class="mt-2 font-semibold text-indigo-950">{{ $secondaryContact['name'] }}</p>
                                <a href="mailto:{{ $secondaryContact['email'] }}" class="mt-2 block break-words text-sm text-indigo-800 underline decoration-indigo-200 underline-offset-4 hover:decoration-amber-400 {{ $focusRing }}">{{ $secondaryContact['email'] }}</a>
                            </div>
                        @endif
                        <div class="border border-slate-200 bg-white p-5">
                            <h3 class="text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase">Programs</h3>
                            <ul class="mt-3 space-y-3">
                                @foreach ($programs as $program)
                                    <li><a href="#program-{{ $program['slug'] }}" class="text-sm leading-relaxed text-indigo-800 underline decoration-indigo-200 underline-offset-4 hover:decoration-amber-400 {{ $focusRing }}">{{ $program['name'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </aside>
                </div>
            </section>

            @include('pages.academics._apply-cta')
        </div>
    </div>

    <script>
        (() => {
            const sectionLinks = [...document.querySelectorAll('[data-college-section-link]')];
            const sections = sectionLinks
                .map((link) => document.getElementById(link.dataset.sectionId))
                .filter(Boolean);
            const programFilter = document.querySelector('[data-college-program-filter]');
            const programCards = [...document.querySelectorAll('[data-college-program-card]')];
            const programStatus = document.querySelector('[data-college-program-status]');
            const sectionNav = document.querySelector('nav[aria-label="On this page"]');
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const setActiveSection = (id) => {
                sectionLinks.forEach((link) => {
                    const active = link.dataset.sectionId === id;
                    if (active) link.setAttribute('aria-current', 'location');
                    else link.removeAttribute('aria-current');
                    link.classList.toggle('border-amber-400', active);
                    link.classList.toggle('text-amber-700', active);
                    link.classList.toggle('border-transparent', !active);
                    link.classList.toggle('text-slate-600', !active);
                });
            };

            const updateActiveSection = () => {
                const activationLine = sectionNav.getBoundingClientRect().bottom + 56;
                const activeSection = sections.filter((section) => section.getBoundingClientRect().top <= activationLine).pop();
                setActiveSection(activeSection?.id || sections[0]?.id);
            };

            sectionLinks.forEach((link) => {
                link.addEventListener('click', (event) => {
                    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                    const target = document.getElementById(link.dataset.sectionId);
                    if (!target) return;
                    event.preventDefault();
                    history.pushState(null, '', link.hash);
                    target.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth' });
                });
            });

            window.addEventListener('scroll', updateActiveSection, { passive: true });
            window.addEventListener('resize', updateActiveSection);
            updateActiveSection();

            programFilter.addEventListener('change', () => {
                const selectedSlug = programFilter.value;
                let selectedCard = null;
                programCards.forEach((card) => {
                    const selected = selectedSlug === 'all' || card.dataset.programSlug === selectedSlug;
                    card.hidden = !selected;
                    if (selectedSlug !== 'all' && selected) selectedCard = card;
                });

                if (selectedSlug === 'all') {
                    programStatus.textContent = `Showing all ${programCards.length} programs.`;
                } else {
                    const selectedName = programFilter.options[programFilter.selectedIndex].text;
                    programStatus.textContent = `Showing ${selectedName}.`;
                    selectedCard.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
                }
            });
        })();
    </script>
@endsection

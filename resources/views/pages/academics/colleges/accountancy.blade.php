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
        $dean = $contacts[0];
        $secondaryContact = $contacts[1] ?? null;
        $sections = ['vision' => 'VISION', 'mission' => 'MISSION', 'contact' => 'CONTACT DETAILS', 'social' => 'SOCIAL MEDIA PAGE', 'programs' => 'PROGRAMS'];
        $focusRing = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
        $programImages = $programs[0]['images'] ?? [];
        $sidebarCrest = 'images/Academics/Colleges and Departments/ACCOUNTANCY LOGO.png';

        // Same order as $contacts. The two file names are swapped: the school confirmed that the man with
        // glasses is Atty. Titan (Dean) and the man in the cream barong is Mr. Ramirez (Program Chair).
        $portraits = ['MR.%20CESAR%20V.%20RAMIREZ.png', 'ATTY%20JOHN%20TITAN.png'];
    @endphp

    {{-- Banner --}}
    <section id="top" class="relative isolate overflow-hidden bg-indigo-950 text-white">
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
                @foreach ($contacts as $index => $person)
                    @if (isset($portraits[$index]))
                        <figure class="{{ $index > 0 ? 'border-t border-slate-200 pt-6' : '' }}">
                            <div class="mx-auto w-52 rounded-full border border-[#b8924a] p-1.5 lg:w-full">
                                <div class="aspect-square overflow-hidden rounded-full bg-slate-200">
                                    <img src="{{ asset($images . $portraits[$index]) }}" alt="Portrait of {{ $person['name'] }}" width="1024" height="1024" class="size-full object-cover object-top">
                                </div>
                            </div>
                            <figcaption class="mt-5">
                                <p class="leading-snug font-semibold tracking-wide text-balance text-indigo-950">{{ $person['name'] }}</p>
                                <p class="mt-1 text-sm text-slate-600">{{ $person['role'] }}</p>
                                @if ($index > 0 && ! empty($person['email']))
                                    <a href="mailto:{{ $person['email'] }}" class="mt-2 block break-words text-sm font-medium text-indigo-800 underline decoration-indigo-200 underline-offset-4 hover:decoration-amber-400 {{ $focusRing }}">{{ $person['email'] }}</a>
                                @endif
                            </figcaption>
                        </figure>
                    @endif
                @endforeach
            </aside>

            <div class="relative isolate min-w-0">
                @if (! empty($programImages['watermark']))
                    <img src="{{ asset($programImages['watermark']) }}" alt="" width="1024" height="1024"
                        class="pointer-events-none absolute top-1/2 left-1/2 -z-10 h-auto w-full max-w-[36rem] -translate-x-1/2 -translate-y-1/2 opacity-10 [clip-path:polygon(30.5%_4.4%,69.5%_4.4%,72%_12%,78%_18%,86.3%_20.6%,86.3%_32.5%,96.5%_32.5%,96.5%_49.5%,86.3%_49.5%,86.3%_77%,82%_85%,72%_89.5%,60%_93%,50%_99.3%,40%_93%,28%_89.5%,18%_85%,13.7%_77%,13.7%_49.5%,3.5%_49.5%,3.5%_32.5%,13.7%_32.5%,13.7%_20.6%,22%_18%,28%_12%)]">
                @endif

                @foreach (['vision' => $vision, 'mission' => $mission] as $id => $statement)
                    <section id="{{ $id }}" aria-labelledby="{{ $id }}-title" class="min-w-0 scroll-mt-40 {{ $loop->first ? '' : 'mt-12 lg:mt-16' }}">
                        <div class="flex items-center gap-3">
                            <h2 id="{{ $id }}-title" class="font-display text-[1.6rem] leading-none font-semibold tracking-wide text-indigo-950 sm:text-[1.9rem]">{{ $sections[$id] }}</h2>
                            <span class="ml-2 h-px min-w-6 flex-1 bg-[#b8924a]/50" aria-hidden="true"></span>
                        </div>
                        <ul class="mt-6 space-y-4">
                            @foreach ((array) $statement as $line)
                                <li class="flex gap-4 text-[1.0625rem] leading-relaxed text-slate-800 xl:text-[1.1875rem] xl:leading-[1.75]">
                                    <span class="mt-[0.8em] h-0.5 w-4 shrink-0 bg-[#b8924a]" aria-hidden="true"></span>
                                    <span class="text-pretty">{{ $line }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>

            @if (! empty($programImages['students']))
                <figure class="mx-auto flex min-h-[420px] w-full min-w-0 items-end justify-center self-end overflow-visible lg:h-[620px] lg:min-h-0 lg:justify-end xl:max-h-[720px]">
                    <img src="{{ asset($programImages['students']) }}" alt="{{ $programImages['studentsAlt'] ?? 'Two Accountancy students in business attire' }}" width="864" height="1152" class="h-[420px] w-full object-contain object-bottom lg:h-full">
                </figure>
            @endif
        </div>
    </div>

    <div class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
            <div class="grid gap-x-14 gap-y-14 lg:grid-cols-2">
                <section id="contact" aria-labelledby="contact-title" class="min-w-0 scroll-mt-40">
                    @include('pages.academics.colleges.arts-and-sciences._heading', ['id' => 'contact', 'title' => $sections['contact']])
                    <div class="mt-8 xl:[&>ul]:grid-cols-2!">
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
                                <img src="{{ asset($sidebarCrest) }}" alt="College of Accountancy crest" width="1024" height="1024" class="size-full object-contain">
                            </div>
                            <h3 class="mt-4 font-display text-lg font-semibold text-indigo-950">College of Accountancy</h3>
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

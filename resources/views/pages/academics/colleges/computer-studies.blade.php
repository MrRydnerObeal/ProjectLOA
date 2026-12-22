@extends('layouts.app')

@section('title', 'College of Computer Studies - Lyceum of Alabang')

@php
    extract(require resource_path('data/colleges/computer-studies.php'));
    $sections = [
        'vision' => 'VISION',
        'mission' => 'MISSION',
        'contact' => 'CONTACT DETAILS',
        'social' => 'SOCIAL MEDIA PAGE',
        'programs' => 'PROGRAMS',
    ];
    $dean = $contacts[0];
    $coordinator = $contacts[1];
    $media['coordinatorPortrait'] = 'images/Academics/COLLEGE OF COMPUTER STUDIES PICTURES/Mr. Andro Philip Banag.png';
    $focusRing = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
@endphp

@section('content')
    <section id="top" class="relative isolate overflow-hidden bg-indigo-950 text-white">
        <img src="{{ asset($media['heroBackgroundImage']) }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[center_70%]">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-indigo-950/95 via-indigo-950/85 to-indigo-950/75"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 hidden text-indigo-100/15 xl:block">
            <svg viewBox="0 0 500 300" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
                <path d="M58 2l38 22v44L58 90 20 68V24ZM202 42l38 22v44l-38 22-38-22V64ZM346 2l38 22v44l-38 22-38-22V24ZM106 158l38 22v44l-38 22-38-22v-44ZM298 158l38 22v44l-38 22-38-22v-44ZM442 108l38 22v44l-38 22-38-22v-44Z" />
                <path d="M96 46h36v34h32M240 86h26v-40h42M384 46h28v40h27M144 202h42v-38h26M336 202h44v-34h24" />
                <circle cx="132" cy="46" r="3" /><circle cx="298" cy="46" r="3" /><circle cx="412" cy="46" r="3" />
                <circle cx="186" cy="164" r="3" /><circle cx="380" cy="168" r="3" />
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
                <h1 class="mt-8 font-display text-[1.75rem] leading-[1.08] font-semibold text-balance sm:text-[2.5rem] lg:text-5xl xl:text-[3.25rem]">COLLEGE OF COMPUTER STUDIES</h1>
                <div class="mt-8 h-[3px] w-16 bg-amber-400"></div>
            </div>
            <div class="relative mt-0 aspect-[9/16] w-24 shrink-0 sm:w-36 lg:w-40">
                <img src="{{ asset($media['bannerImage']) }}" alt="College of Computer Studies vertical banner" width="864" height="1536" class="size-full object-contain">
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
                            <a href="#{{ $id }}" data-ccs-section-link data-section-id="{{ $id }}"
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
                <select data-ccs-program-filter class="min-h-10 max-w-full border border-slate-300 bg-white px-3 text-sm font-medium text-indigo-950 {{ $focusRing }}">
                    <option value="all">All CCS programs</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program['slug'] }}">{{ $program['name'] }}</option>
                    @endforeach
                </select>
            </label>
        </div>
    </nav>

    <div class="bg-[#fbfaf5]">
        <div class="mx-auto grid max-w-7xl gap-x-10 gap-y-12 px-4 pt-12 pb-14 sm:px-6 sm:pt-16 lg:grid-cols-[15rem_minmax(0,1fr)_22rem] lg:gap-x-10 lg:px-8 xl:grid-cols-[16rem_minmax(0,1fr)_24rem] xl:gap-x-12">
            <aside aria-label="CCS personnel" class="space-y-6 text-center lg:sticky lg:top-28 lg:self-start">
                <figure>
                    <div class="mx-auto w-52 rounded-full border border-[#b8924a] p-1.5 lg:w-full">
                        <div class="aspect-square overflow-hidden rounded-full bg-slate-200">
                            <img src="{{ asset($media['deanPortrait']) }}" alt="Portrait of {{ $dean['name'] }}" width="1200" height="1600" class="size-full object-cover object-top">
                        </div>
                    </div>
                    <figcaption class="mt-5">
                        <p class="leading-snug font-semibold tracking-wide text-balance text-indigo-950">{{ $dean['name'] }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $dean['role'] }}</p>
                    </figcaption>
                </figure>

                <section aria-labelledby="coordinator-title" class="border-t border-slate-200 pt-6">
                    <figure>
                        <div class="mx-auto w-52 rounded-full border border-[#b8924a] p-1.5 lg:w-full">
                            <div class="aspect-square overflow-hidden rounded-full bg-slate-200">
                                <img src="{{ asset($media['coordinatorPortrait']) }}" alt="Portrait of {{ $coordinator['name'] }}" width="1200" height="1600" class="size-full object-cover object-top">
                            </div>
                        </div>
                        <figcaption class="mt-5">
                            <p id="coordinator-title" class="leading-snug font-semibold tracking-wide text-balance text-indigo-950">{{ $coordinator['name'] }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $coordinator['role'] }}</p>
                            <a href="mailto:{{ $coordinator['email'] }}" class="mt-2 block break-words text-sm font-medium text-indigo-800 underline decoration-indigo-200 underline-offset-4 hover:decoration-amber-400 {{ $focusRing }}">
                                {{ $coordinator['email'] }}
                            </a>
                        </figcaption>
                    </figure>
                </section>
            </aside>

            <div class="relative isolate space-y-12 sm:space-y-14">
                <img src="{{ asset($media['crestImage']) }}" alt="" aria-hidden="true" width="864" height="864"
                    class="pointer-events-none absolute top-1/2 left-1/2 -z-10 h-auto w-full max-w-[32rem] -translate-x-1/2 -translate-y-1/2 object-contain opacity-10 select-none">

                <section id="vision" aria-labelledby="vision-title" class="scroll-mt-40">
                    <div class="flex items-center gap-3">
                        <h2 id="vision-title" class="font-display text-[1.6rem] leading-none font-semibold tracking-wide text-indigo-950 sm:text-[1.9rem]">VISION</h2>
                        <span class="ml-2 h-px min-w-6 flex-1 bg-[#b8924a]/50" aria-hidden="true"></span>
                    </div>
                    <ul class="mt-6 space-y-4">
                        <li class="flex gap-4 text-[1.0625rem] leading-relaxed text-slate-800">
                            <span class="mt-[0.8em] h-0.5 w-4 shrink-0 bg-[#b8924a]" aria-hidden="true"></span>
                            <span class="text-pretty">{{ $vision }}</span>
                        </li>
                    </ul>
                </section>

                <section id="mission" aria-labelledby="mission-title" class="scroll-mt-40">
                    <div class="flex items-center gap-3">
                        <h2 id="mission-title" class="font-display text-[1.6rem] leading-none font-semibold tracking-wide text-indigo-950 sm:text-[1.9rem]">MISSION</h2>
                        <span class="ml-2 h-px min-w-6 flex-1 bg-[#b8924a]/50" aria-hidden="true"></span>
                    </div>
                    <ul class="mt-6 space-y-4">
                        <li class="flex gap-4 text-[1.0625rem] leading-relaxed text-slate-800">
                            <span class="mt-[0.8em] h-0.5 w-4 shrink-0 bg-[#b8924a]" aria-hidden="true"></span>
                            <span class="text-pretty">{{ $mission }}</span>
                        </li>
                    </ul>
                </section>
            </div>

            @if (! empty($media['studentsCutoutImage']))
                <figure class="mx-auto flex min-h-[36rem] w-full items-end justify-center self-end lg:min-h-[38rem]">
                    <img src="{{ asset($media['studentsCutoutImage']) }}" alt="Two students wearing the College of Computer Studies uniform" width="832" height="1248" class="h-[32rem] w-full object-contain object-bottom sm:h-[36rem] lg:h-[38rem]">
                </figure>
            @else
                <div class="grid min-h-56 place-items-center border border-dashed border-slate-300 bg-white text-sm text-slate-500">CCS student image coming soon</div>
            @endif
        </div>
    </div>

    <div class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
            <div class="grid gap-x-14 gap-y-14 lg:grid-cols-2">
                <section id="contact" aria-labelledby="contact-title" class="min-w-0 scroll-mt-40">
                    <div class="flex items-center gap-3">
                        <x-academics.icon name="contact" class="size-7 shrink-0 text-[#a67c2e]" />
                        <h2 id="contact-title" class="font-display text-[1.6rem] leading-none font-semibold tracking-wide text-indigo-950 sm:text-[1.9rem]">CONTACT DETAILS</h2>
                        <span class="ml-2 h-px min-w-6 flex-1 bg-[#b8924a]/50" aria-hidden="true"></span>
                    </div>
                    <div class="mt-8">
                        <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc 138" />
                    </div>
                </section>

                <section id="social" aria-labelledby="social-title" class="min-w-0 scroll-mt-40">
                    <div class="flex items-center gap-3">
                        <x-academics.icon name="social" class="size-7 shrink-0 text-[#a67c2e]" />
                        <h2 id="social-title" class="font-display text-[1.6rem] leading-none font-semibold tracking-wide text-indigo-950 sm:text-[1.9rem]">SOCIAL MEDIA PAGE</h2>
                        <span class="ml-2 h-px min-w-6 flex-1 bg-[#b8924a]/50" aria-hidden="true"></span>
                    </div>
                    <div class="mt-8 grid gap-3">
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                            class="group flex items-center gap-4 border border-slate-200 bg-white p-4 transition-colors hover:border-indigo-300 sm:p-5 {{ $focusRing }}">
                            <span class="grid size-11 shrink-0 place-items-center rounded-sm bg-[#1877f2] text-white">
                                <x-academics.icon name="facebook" class="size-6" />
                            </span>
                            <span class="min-w-0 flex-1 font-semibold text-indigo-950 group-hover:underline group-hover:decoration-amber-400 group-hover:underline-offset-4">{{ $social['name'] }}</span>
                            <x-academics.icon name="external" class="size-5 shrink-0 text-slate-400 transition-colors group-hover:text-indigo-800" />
                            <span class="sr-only">(opens in a new tab)</span>
                        </a>
                        <a href="{{ $socialGroup['url'] }}" target="_blank" rel="noopener noreferrer"
                            class="group flex items-center gap-4 border border-slate-200 bg-white p-4 transition-colors hover:border-indigo-300 sm:p-5 {{ $focusRing }}">
                            <span class="grid size-11 shrink-0 place-items-center rounded-sm bg-[#1877f2] text-white">
                                <x-academics.icon name="facebook" class="size-6" />
                            </span>
                            <span class="min-w-0 flex-1 font-semibold text-indigo-950 group-hover:underline group-hover:decoration-amber-400 group-hover:underline-offset-4">{{ $socialGroup['name'] }}</span>
                            <x-academics.icon name="external" class="size-5 shrink-0 text-slate-400 transition-colors group-hover:text-indigo-800" />
                            <span class="sr-only">(opens in a new tab)</span>
                        </a>
                    </div>
                </section>
            </div>

            <section id="programs" aria-labelledby="programs-title" class="mt-16 scroll-mt-40 sm:mt-20">
                <div class="flex items-center gap-3">
                    <x-academics.icon name="programs" class="size-7 shrink-0 text-[#a67c2e]" />
                    <h2 id="programs-title" class="font-display text-[1.6rem] leading-none font-semibold tracking-wide text-indigo-950 sm:text-[1.9rem]">PROGRAMS</h2>
                    <span class="ml-2 h-px min-w-6 flex-1 bg-[#b8924a]/50" aria-hidden="true"></span>
                </div>
                <p data-ccs-program-status aria-live="polite" class="mt-3 text-sm text-slate-600">Showing all {{ count($programs) }} CCS programs.</p>

                <div class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_18rem] xl:gap-12">
                    <div class="space-y-8">
                        @foreach ($programs as $program)
                            <article id="program-{{ $program['slug'] }}" data-ccs-program-card data-program-slug="{{ $program['slug'] }}" class="border border-slate-200 bg-white">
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
                                <img src="{{ asset($media['crestImage']) }}" alt="" width="864" height="864" class="size-full object-contain">
                            </div>
                            <h3 class="mt-4 font-display text-lg font-semibold text-indigo-950">College of Computer Studies</h3>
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
                        <div class="border border-slate-200 bg-white p-5">
                            <h3 class="text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase">Programs</h3>
                            <ul class="mt-3 space-y-3">
                                @foreach ($programs as $program)
                                    <li><a href="{{ route('academics.program', $program['slug']) }}" class="text-sm leading-relaxed text-indigo-800 underline decoration-indigo-200 underline-offset-4 hover:decoration-amber-400 {{ $focusRing }}">{{ $program['name'] }}</a></li>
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
            const sectionLinks = [...document.querySelectorAll('[data-ccs-section-link]')];
            const sections = sectionLinks
                .map((link) => document.getElementById(link.dataset.sectionId))
                .filter(Boolean);
            const programFilter = document.querySelector('[data-ccs-program-filter]');
            const programCards = [...document.querySelectorAll('[data-ccs-program-card]')];
            const programStatus = document.querySelector('[data-ccs-program-status]');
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
                    programStatus.textContent = `Showing all ${programCards.length} CCS programs.`;
                } else {
                    const selectedName = programFilter.options[programFilter.selectedIndex].text;
                    programStatus.textContent = `Showing ${selectedName}.`;
                    selectedCard.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
                }
            });
        })();
    </script>
@endsection

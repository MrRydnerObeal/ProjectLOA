@extends('layouts.app')

@section('title', 'Colleges Directory - Lyceum of Alabang')

@php
    $colleges = require resource_path('data/colleges.php');

    // ?college=slug picks the college (works without JavaScript); the script then switches without reloading.
    $selected = (string) request()->query('college');
    $selected = isset($colleges[$selected]) ? $selected : array_key_first($colleges);

    // Some colleges sent only "." for their vision and mission: treat that as not supplied yet.
    $supplied = fn ($text) => trim(implode('', (array) $text), " .\n") !== '';

    $sectionTitle = 'text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase';
    $focusRing = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
@endphp

@section('content')
    <x-academics.department title="Colleges Directory" intro="Our colleges and the programs they run." :cta="false">
        <div data-college-navigator class="grid gap-8 md:grid-cols-[14rem_minmax(0,1fr)] lg:grid-cols-[17rem_minmax(0,1fr)] lg:gap-12">
            {{-- Phones: one compact selector. --}}
            <form method="GET" action="{{ route('academics.directory') }}" class="md:hidden">
                <label for="college-select" class="{{ $sectionTitle }}">Colleges</label>
                <select id="college-select" name="college" data-college-select
                    class="mt-2 block w-full rounded-sm border border-slate-400 bg-white px-3 py-3 text-base font-medium text-indigo-950 {{ $focusRing }}">
                    @foreach ($colleges as $slug => $college)
                        <option value="{{ $slug }}" @selected($slug === $selected)>{{ $college['name'] }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="mt-3 rounded-sm bg-indigo-950 px-5 py-3 font-semibold text-white">View college</button></noscript>
            </form>

            {{-- Tablets and desktops: the full list stays in view beside the college. --}}
            <nav aria-labelledby="college-list-title" class="hidden md:block">
                <div class="sticky top-28">
                    <p id="college-list-title" class="{{ $sectionTitle }}">Colleges</p>
                    <ul class="mt-4 border-l border-slate-300">
                        @foreach ($colleges as $slug => $college)
                            <li>
                                <a href="{{ route('academics.directory', ['college' => $slug]) }}" data-college-link="{{ $slug }}" @if ($slug === $selected) aria-current="true" @endif
                                    class="-ml-px block border-l-[3px] border-transparent py-2.5 pr-3 pl-4 text-sm leading-snug text-slate-700 transition-colors hover:border-slate-400 hover:text-indigo-950 aria-[current=true]:border-amber-400 aria-[current=true]:bg-white aria-[current=true]:font-semibold aria-[current=true]:text-indigo-950 {{ $focusRing }}">{{ $college['name'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </nav>

            <div class="min-w-0 scroll-mt-28" data-college-panels>
                <p class="sr-only" aria-live="polite" data-college-status></p>

                @foreach ($colleges as $slug => $college)
                    <article id="{{ Str::slug($college['name']) }}" data-college-panel="{{ $slug }}" aria-labelledby="{{ $slug }}-title" @if ($slug !== $selected) hidden @endif
                        class="scroll-mt-28 border border-slate-200 border-t-[3px] border-t-amber-400 bg-white">
                        <header class="px-5 py-6 sm:px-8 sm:py-8">
                            <h2 id="{{ $slug }}-title" class="font-display text-[1.75rem] leading-tight font-semibold text-balance text-indigo-950 sm:text-4xl">{{ $college['name'] }}</h2>
                            <a href="{{ route($college['route']) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-indigo-800 underline-offset-4 hover:underline {{ $focusRing }}">
                                View college page
                                <x-academics.icon name="arrow" class="size-4" />
                            </a>
                        </header>

                        {{-- Each block appears only when the college has supplied it. Its degree programs are its departments. --}}
                        @if ($college['programs'])
                            <section class="border-t border-slate-200 px-5 py-6 sm:px-8" aria-labelledby="{{ $slug }}-programs">
                                <h3 id="{{ $slug }}-programs" class="{{ $sectionTitle }}">Programs</h3>
                                <ul class="mt-2 divide-y divide-slate-200">
                                    @foreach ($college['programs'] as $program)
                                        <li>
                                            <a href="{{ route('academics.program', $program['slug']) }}" class="group flex items-center justify-between gap-4 py-3.5 {{ $focusRing }}">
                                                <span>
                                                    <span class="block leading-snug font-semibold text-indigo-950 group-hover:underline group-hover:decoration-amber-400 group-hover:underline-offset-4">{{ $program['name'] }}</span>
                                                    @if (! empty($program['majors']))
                                                        <span class="mt-1 block text-sm text-slate-600">{{ implode(', ', $program['majors']) }}</span>
                                                    @endif
                                                </span>
                                                <x-academics.icon name="arrow" class="size-4 shrink-0 text-amber-700" />
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if ($college['contacts'])
                            <section class="border-t border-slate-200 px-5 py-6 sm:px-8" aria-labelledby="{{ $slug }}-personnel">
                                <h3 id="{{ $slug }}-personnel" class="{{ $sectionTitle }}">Personnel</h3>
                                <ul class="mt-4 grid gap-x-8 gap-y-5 lg:grid-cols-2">
                                    @foreach ($college['contacts'] as $person)
                                        <li>
                                            <p class="leading-snug font-semibold tracking-wide text-indigo-950">{{ $person['name'] }}</p>
                                            <p class="mt-1 text-sm text-slate-600">{{ $person['role'] }}</p>
                                        </li>
                                    @endforeach
                                </ul>
                                <a href="{{ route($college['route']) }}#contact" class="mt-5 inline-block text-sm font-semibold text-indigo-800 underline-offset-4 hover:underline {{ $focusRing }}">Contact details</a>
                            </section>
                        @endif

                        @foreach (['Vision' => $college['vision'], 'Mission' => $college['mission']] as $heading => $text)
                            @if ($supplied($text))
                                <section class="border-t border-slate-200 px-5 py-6 sm:px-8" aria-labelledby="{{ $slug }}-{{ Str::lower($heading) }}">
                                    <h3 id="{{ $slug }}-{{ Str::lower($heading) }}" class="{{ $sectionTitle }}">{{ $heading }}</h3>
                                    @if (is_array($text))
                                        <ul class="mt-4 max-w-3xl space-y-3">
                                            @foreach ($text as $line)
                                                <li class="flex gap-3 leading-relaxed text-slate-800">
                                                    <span class="mt-[0.75em] h-0.5 w-3 shrink-0 bg-amber-400" aria-hidden="true"></span>
                                                    <span>{{ $line }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="mt-4 max-w-3xl leading-relaxed text-slate-800">{{ $text }}</p>
                                    @endif
                                </section>
                            @endif
                        @endforeach
                    </article>
                @endforeach
            </div>
        </div>
    </x-academics.department>
@endsection

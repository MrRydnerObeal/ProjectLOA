@extends('layouts.app')

@section('title', 'College Degree Programs - Lyceum of Alabang')

@php
    // Names, people and programs come from resources/data/colleges/ exactly as each college supplied them.
    // Colleges with one program sit two to a row, so they come first; colleges with more take a full row each.
    $colleges = collect(require resource_path('data/colleges.php'))
        ->sortBy(fn ($college) => count($college['programs']) > 1 ? 1 : 0);

    // College logos, in public/images/admissions/programs/ (also used by Admissions > Program Offerings).
    $logos = [
        'arts-and-sciences' => 'CAS.jpeg',
        'accountancy' => 'BSA.jpeg',
        'business-administration' => 'BSBA.jpeg',
        'computer-studies' => 'CCS.jpeg',
        'customs-administration' => 'BSCA.jpeg',
        'criminal-justice' => 'CCJ.jpeg',
        'education' => 'EDUC.jpeg',
        'engineering' => 'COE.jpeg',
        'real-estate-management' => 'CREM.jpeg',
        'tourism-and-hospitality-management' => 'CTHM.jpeg',
    ];

    $focusRing = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
    $button = "inline-flex min-h-10 items-center rounded-md px-3 text-sm font-semibold whitespace-nowrap transition-colors {$focusRing}";
@endphp

@section('content')
    <x-academics.hero title="College Degree Programs" logo
        :intro="'Explore undergraduate degree programs across ' . $colleges->count() . ' academic colleges at Lyceum of Alabang.'" />

    <div class="bg-stone-50">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:py-14">
            <section aria-labelledby="directory-title"
                class="flex flex-col gap-5 rounded-lg border border-l-4 border-slate-200 border-l-amber-400 bg-gradient-to-r from-amber-50 to-indigo-50 p-5 sm:p-7 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 id="directory-title" class="font-display text-2xl leading-tight font-semibold text-balance text-indigo-950 sm:text-[1.75rem]">Looking for College Deans &amp; Program Coordinators?</h2>
                    <p class="mt-2 text-slate-600">Browse all {{ $colleges->count() }} colleges with their personnel and programs.</p>
                </div>
                <a href="{{ route('academics.directory') }}" class="inline-flex min-h-11 shrink-0 items-center gap-2 self-start rounded-md bg-indigo-950 px-5 font-semibold text-white transition-colors hover:bg-indigo-900 lg:self-auto {{ $focusRing }}">
                    Open Colleges Directory
                    <x-academics.icon name="arrow" class="size-4" />
                </a>
            </section>

            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                @foreach ($colleges as $slug => $college)
                    @php
                        $dean = collect($college['contacts'])->first(fn ($person) => str_starts_with($person['role'], 'Dean'));
                        $wide = count($college['programs']) > 1;
                    @endphp
                    <section id="{{ Str::slug($college['name']) }}" aria-labelledby="{{ $slug }}-title"
                        class="flex scroll-mt-28 flex-col rounded-lg border border-slate-200 bg-white p-4 shadow-xs sm:p-5 {{ $wide ? 'lg:col-span-2' : '' }}">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-3">
                                <img src="{{ asset('images/admissions/programs/' . $logos[$slug]) }}" alt="" width="56" height="56" class="size-14 shrink-0 object-contain">
                                <div class="min-w-0">
                                    <h2 id="{{ $slug }}-title" class="text-lg leading-snug font-semibold text-balance text-indigo-950">{{ $college['name'] }}</h2>
                                    @if ($dean)
                                        <p class="mt-0.5 text-sm text-slate-600">Dean: {{ $dean['name'] }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <a href="{{ route('academics.directory', ['college' => $slug]) }}" aria-label="Directory, {{ $college['name'] }}" class="{{ $button }} border border-slate-300 text-indigo-950 hover:bg-stone-100">Directory</a>
                                <a href="{{ route($college['route']) }}" aria-label="College Page, {{ $college['name'] }}" class="{{ $button }} bg-indigo-900 text-white hover:bg-indigo-800">College Page</a>
                            </div>
                        </div>

                        <ul class="mt-5 grid grow gap-4 {{ $wide ? 'md:grid-cols-2' : '' }}">
                            @foreach ($college['programs'] as $program)
                                <li>
                                    <a href="{{ route('academics.program', $program['slug']) }}"
                                        class="group flex h-full flex-col rounded-md border border-t-[3px] border-slate-200 border-t-amber-400 bg-stone-50 p-5 transition-colors hover:border-x-slate-300 hover:border-b-slate-300 hover:bg-white {{ $focusRing }}">
                                        <h3 class="leading-snug font-semibold text-indigo-950">{{ $program['name'] }}</h3>
                                        @if (! empty($program['majors']))
                                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ implode(', ', $program['majors']) }}</p>
                                        @endif
                                        <span class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-semibold text-indigo-800">
                                            Learn more
                                            <x-academics.icon name="arrow" class="size-4 transition-transform group-hover:translate-x-1 motion-reduce:transition-none" />
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
        </div>
    </div>

    <section class="border-t-4 border-amber-400 bg-indigo-950 text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-10 sm:flex-row sm:items-center sm:justify-between sm:py-12">
            <div>
                <h2 class="font-display text-2xl font-semibold sm:text-3xl">Ready to join Lyceum of Alabang?</h2>
                <p class="mt-2 text-indigo-200">See the requirements and steps to enroll.</p>
            </div>
            <a href="{{ route('admissions.procedures') }}" class="inline-flex min-h-11 items-center gap-2 self-start rounded-md bg-amber-100 px-5 font-semibold text-indigo-950 transition-colors hover:bg-amber-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300 sm:self-auto">
                How to Enroll
                <x-academics.icon name="arrow" class="size-4" />
            </a>
        </div>
    </section>
@endsection

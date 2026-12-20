@extends('layouts.app')

{{--
    One college program, reached from /academics/programs/{slug}. A slug from resources/data/colleges/ shows that program
    (see _program.blade.php); any other slug keeps the sample page below, used by the sample cards on the College page.
--}}
@php
    $collegeSlug = null;
    foreach (require resource_path('data/colleges.php') as $key => $item) {
        foreach ($item['programs'] as $record) {
            if ($record['slug'] === ($slug ?? null)) {
                [$collegeSlug, $college, $program] = [$key, $item, $record];
            }
        }
    }

    $program = $program ?? [
        'name' => (string) str($slug ?? 'program')->headline(),
        'department' => 'Department',
        'duration' => '4 years',
        'overview' => 'Write an overview of the program here: what it is, who it is for, and what makes it special.',
        'outcomes' => ['What graduates can do (1)', 'What graduates can do (2)', 'What graduates can do (3)'],
        'careers' => ['Career path', 'Career path', 'Career path', 'Career path'],
        'years' => ['First Year', 'Second Year', 'Third Year', 'Fourth Year'],
    ];
@endphp

@section('title', $program['name'] . ' - Lyceum of Alabang')

@section('content')
    @if ($collegeSlug)
        @include('pages.academics._program')
    @else
    <x-academics.department :title="$program['name']" :intro="$program['department'] . ' · ' . $program['duration']" :cta="false">
        <div class="grid gap-12 lg:grid-cols-[1fr_20rem]">
            <div class="min-w-0 space-y-14">
                <x-academics.section id="overview" title="Overview">
                    <p class="max-w-3xl text-lg leading-relaxed text-slate-800">{{ $program['overview'] }}</p>
                </x-academics.section>

                <x-academics.section id="outcomes" title="What you will learn">
                    <ul class="max-w-3xl space-y-4">
                        @foreach ($program['outcomes'] as $outcome)
                            <li class="flex gap-4 text-lg text-slate-800"><span class="mt-[0.7em] h-[3px] w-4 shrink-0 bg-amber-400" aria-hidden="true"></span>{{ $outcome }}</li>
                        @endforeach
                    </ul>
                </x-academics.section>

                <x-academics.section id="curriculum" title="Curriculum">
                    <div class="divide-y divide-slate-200 border-y border-slate-200 bg-white">
                        @foreach ($program['years'] as $year)
                            <details class="group" @if ($loop->first) open @endif>
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-semibold text-indigo-950 transition-colors hover:bg-stone-50 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-indigo-700 [&::-webkit-details-marker]:hidden">
                                    {{ $year }}
                                    <svg class="size-4 shrink-0 text-amber-700 transition-transform group-open:rotate-180 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 8 4 4 4-4" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                </summary>
                                <p class="px-5 pb-5 text-slate-600">List the subjects for the {{ strtolower($year) }} here.</p>
                            </details>
                        @endforeach
                    </div>
                </x-academics.section>
            </div>

            <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                <div class="border border-slate-200 border-t-[3px] border-t-amber-400 bg-white p-6">
                    <h2 class="font-display text-2xl font-semibold text-indigo-950">Career Opportunities</h2>
                    <ul class="mt-4 divide-y divide-slate-100 text-slate-700">
                        @foreach ($program['careers'] as $career)
                            <li class="py-2">{{ $career }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-indigo-950 p-6 text-white">
                    <p class="font-display text-2xl font-semibold">Interested in this program?</p>
                    <a href="{{ route('admissions.procedures') }}" class="mt-5 block rounded-sm bg-amber-400 px-4 py-3 text-center font-semibold text-indigo-950 transition-colors hover:bg-amber-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300">How to Enroll</a>
                    <a href="{{ route('academics.college') }}" class="mt-3 block py-2 text-center text-sm text-indigo-200 underline-offset-4 hover:text-white hover:underline focus-visible:outline-2 focus-visible:outline-white">Back to all programs</a>
                </div>
            </aside>
        </div>
    </x-academics.department>
    @endif
@endsection

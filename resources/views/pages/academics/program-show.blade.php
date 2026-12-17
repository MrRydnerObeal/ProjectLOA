@extends('layouts.app')

{{-- One college program. Reached from /academics/programs/{slug}; later AcademicController passes the real $program. --}}
@php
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
    <x-page-header module="Academics" :title="$program['name']" :intro="$program['department'] . ' · ' . $program['duration']" />

    <section class="mx-auto grid max-w-6xl gap-12 px-4 py-12 sm:py-16 lg:grid-cols-[1fr_20rem]">
        <div class="space-y-12">
            <div>
                <x-section-title title="Overview" />
                <p class="mt-4 leading-relaxed text-slate-700">{{ $program['overview'] }}</p>
            </div>

            <div>
                <x-section-title title="What you will learn" />
                <ul class="mt-4 space-y-2">
                    @foreach ($program['outcomes'] as $outcome)
                        <li class="flex gap-3 text-slate-700"><span class="mt-2 size-2 shrink-0 rounded-full bg-amber-500"></span>{{ $outcome }}</li>
                    @endforeach
                </ul>
            </div>

            <div>
                <x-section-title title="Curriculum" />
                <div class="mt-4 space-y-3">
                    @foreach ($program['years'] as $year)
                        <details class="group rounded-xl border border-slate-200 bg-white" @if ($loop->first) open @endif>
                            <summary class="cursor-pointer list-none px-5 py-4 font-semibold text-slate-900 [&::-webkit-details-marker]:hidden">
                                {{ $year }}
                                <span class="float-right text-indigo-800 group-open:rotate-180" aria-hidden="true">&#9662;</span>
                            </summary>
                            <p class="px-5 pb-5 text-sm text-slate-600">List the subjects for the {{ strtolower($year) }} here.</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="space-y-6 lg:sticky lg:top-6 lg:self-start">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-900">Career Opportunities</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    @foreach ($program['careers'] as $career)
                        <li>{{ $career }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-2xl bg-indigo-950 p-6 text-white">
                <p class="font-semibold">Interested in this program?</p>
                <a href="{{ route('admissions.procedures') }}" class="mt-4 block rounded-md bg-amber-400 px-4 py-2 text-center font-semibold text-indigo-950 hover:bg-amber-300">How to Enroll</a>
                <a href="{{ route('academics.college') }}" class="mt-3 block text-center text-sm text-indigo-200 hover:text-white hover:underline">Back to all programs</a>
            </div>
        </aside>
    </section>
@endsection

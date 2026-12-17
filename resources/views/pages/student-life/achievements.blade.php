@extends('layouts.app')

@section('title', 'Achievements - Lyceum of Alabang')

@php
    // Sample list. Later StudentLifeController passes $achievements (Achievement model).
    $achievements = $achievements ?? [
        ['title' => 'Award or competition name', 'who' => 'Student or team name', 'year' => 'Year'],
        ['title' => 'Award or competition name', 'who' => 'Student or team name', 'year' => 'Year'],
        ['title' => 'Award or competition name', 'who' => 'Student or team name', 'year' => 'Year'],
        ['title' => 'Award or competition name', 'who' => 'Student or team name', 'year' => 'Year'],
    ];
@endphp

@section('content')
    <x-page-header module="Student Life" title="Achievements" intro="Celebrating our students' wins." />

    <section class="mx-auto max-w-4xl px-4 py-12 sm:py-16">
        <ul class="space-y-4">
            @foreach ($achievements as $achievement)
                <li class="flex items-center gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-amber-400 text-xl text-indigo-950" aria-hidden="true">&#9733;</span>
                    <div class="flex-1">
                        <h2 class="font-semibold text-slate-900">{{ $achievement['title'] }}</h2>
                        <p class="text-sm text-slate-600">{{ $achievement['who'] }}</p>
                    </div>
                    <span class="text-sm font-semibold text-indigo-800">{{ $achievement['year'] }}</span>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

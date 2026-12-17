@extends('layouts.app')

@section('title', 'Background - Lyceum of Alabang')

@php
    // TODO content: replace with the school's real history milestones.
    $milestones = [
        ['year' => '2003', 'title' => 'The school is founded', 'text' => 'Describe how the school started.'],
        ['year' => 'Year', 'title' => 'Milestone', 'text' => 'Describe this milestone.'],
        ['year' => 'Year', 'title' => 'Milestone', 'text' => 'Describe this milestone.'],
        ['year' => 'Today', 'title' => 'Where we are now', 'text' => 'Describe the school today.'],
    ];
@endphp

@section('content')
    <x-page-header module="About Us" title="Background" intro="Our history and how we grew." />

    <section class="mx-auto grid max-w-6xl gap-12 px-4 py-12 sm:py-16 lg:grid-cols-[1fr_1fr]">
        <div>
            <x-section-title title="Our Story" />
            <div class="mt-6 space-y-4 leading-relaxed text-slate-700">
                <p>Write a few paragraphs about the history of Lyceum of Alabang here.</p>
                <p>Add more paragraphs as needed.</p>
            </div>
        </div>

        <ol class="relative space-y-8 border-l-2 border-amber-400 pl-8">
            @foreach ($milestones as $milestone)
                <li class="relative">
                    <span class="absolute top-1 -left-[2.55rem] size-4 rounded-full border-4 border-white bg-indigo-900 ring-2 ring-amber-400"></span>
                    <p class="text-sm font-bold text-indigo-800">{{ $milestone['year'] }}</p>
                    <p class="mt-1 font-semibold text-slate-900">{{ $milestone['title'] }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ $milestone['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>
@endsection

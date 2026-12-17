@extends('layouts.app')

@section('title', 'College - Lyceum of Alabang')

@php
    // Sample list. Later AcademicController passes $programs (Program model); each card links to its detail page.
    $programs = $programs ?? [
        ['slug' => 'sample-program-one', 'name' => 'Program name', 'department' => 'Department'],
        ['slug' => 'sample-program-two', 'name' => 'Program name', 'department' => 'Department'],
        ['slug' => 'sample-program-three', 'name' => 'Program name', 'department' => 'Department'],
        ['slug' => 'sample-program-four', 'name' => 'Program name', 'department' => 'Department'],
        ['slug' => 'sample-program-five', 'name' => 'Program name', 'department' => 'Department'],
        ['slug' => 'sample-program-six', 'name' => 'Program name', 'department' => 'Department'],
    ];
@endphp

@section('content')
    <x-page-header module="Academics" title="College" intro="Degree programs that prepare you for your career." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <x-section-title title="Degree Programs" />
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($programs as $program)
                <x-info-card :href="route('academics.program', $program['slug'])" :eyebrow="$program['department']" :title="$program['name']">
                    A one-line summary of the program.
                </x-info-card>
            @endforeach
        </div>

        @include('pages.academics._apply-cta')
    </section>
@endsection

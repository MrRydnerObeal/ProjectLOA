@extends('layouts.app')

@section('title', 'Departments - Lyceum of Alabang')

@php
    // Sample list. Later AcademicController passes $departments (Department model).
    $departments = $departments ?? [
        ['name' => 'Department name', 'head' => 'Name of department head', 'programs' => 3],
        ['name' => 'Department name', 'head' => 'Name of department head', 'programs' => 2],
        ['name' => 'Department name', 'head' => 'Name of department head', 'programs' => 4],
        ['name' => 'Department name', 'head' => 'Name of department head', 'programs' => 2],
        ['name' => 'Department name', 'head' => 'Name of department head', 'programs' => 3],
        ['name' => 'Department name', 'head' => 'Name of department head', 'programs' => 1],
    ];
@endphp

@section('content')
    <x-page-header module="Academics" title="Departments" intro="The academic departments that run our programs." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($departments as $department)
                <li class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-indigo-950">{{ $department['name'] }}</h2>
                    <p class="mt-2 text-sm text-slate-600">Head: {{ $department['head'] }}</p>
                    <p class="mt-4 inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">
                        {{ $department['programs'] }} {{ Str::plural('program', $department['programs']) }}
                    </p>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

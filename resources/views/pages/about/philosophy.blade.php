@extends('layouts.app')

@section('title', 'Philosophy - Lyceum of Alabang')

@php
    // TODO content: replace with the school's official vision, mission and core values.
    $values = ['Core value one', 'Core value two', 'Core value three', 'Core value four'];
@endphp

@section('content')
    <x-page-header module="About Us" title="Philosophy" intro="The beliefs that guide how we teach and serve our students." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-wider text-amber-700">Vision</p>
                <p class="mt-3 text-lg leading-relaxed text-slate-800">Write the school's vision statement here.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-wider text-amber-700">Mission</p>
                <p class="mt-3 text-lg leading-relaxed text-slate-800">Write the school's mission statement here.</p>
            </div>
        </div>

        <x-section-title title="Core Values" class="mt-16" />
        <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($values as $value)
                <li class="rounded-2xl bg-indigo-950 p-6 text-white">
                    <span class="text-3xl font-bold text-amber-300">{{ $loop->iteration }}</span>
                    <p class="mt-3 font-semibold">{{ $value }}</p>
                    <p class="mt-1 text-sm text-indigo-200">One line explaining this value.</p>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

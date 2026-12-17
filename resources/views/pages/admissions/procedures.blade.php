@extends('layouts.app')

@section('title', 'Procedures - Lyceum of Alabang')

@php
    // TODO content: confirm the steps with the Admissions Office.
    $steps = [
        ['title' => 'Prepare your requirements', 'text' => 'Gather the documents listed on the Requirements page.'],
        ['title' => 'Fill out the application form', 'text' => 'Get the form from the Admissions Office or online.'],
        ['title' => 'Take the entrance exam', 'text' => 'Schedule your exam with the Admissions Office.'],
        ['title' => 'Check your result', 'text' => 'Look up your result on the Test Results page.'],
        ['title' => 'Pay the fees', 'text' => 'Settle your enrollment fees at the Accounting Office.'],
        ['title' => 'Get your class schedule', 'text' => 'Receive your schedule and student ID. Welcome to Lyceum!'],
    ];
@endphp

@section('content')
    <x-page-header module="Admissions" title="Procedures" intro="How to enroll, step by step." />

    <section class="mx-auto max-w-3xl px-4 py-12 sm:py-16">
        <ol class="space-y-4">
            @foreach ($steps as $step)
                <li class="flex gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-indigo-950 font-bold text-amber-300">{{ $loop->iteration }}</span>
                    <div>
                        <h2 class="font-semibold text-slate-900">{{ $step['title'] }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>

        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('admissions.requirements') }}" class="rounded-md bg-indigo-900 px-5 py-3 font-semibold text-white hover:bg-indigo-800">See Requirements</a>
            <a href="{{ route('admissions.test-results') }}" class="rounded-md border border-slate-300 bg-white px-5 py-3 font-semibold text-slate-800 hover:bg-slate-50">Check Test Results</a>
        </div>
    </section>
@endsection

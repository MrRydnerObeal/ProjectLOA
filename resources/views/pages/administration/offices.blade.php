@extends('layouts.app')

@section('title', 'Offices - Lyceum of Alabang')

@php
    // TODO content: keep the school's real offices and fill in their location, email and hours.
    $offices = [
        ['name' => "Registrar's Office", 'text' => 'Enrollment records, transcripts and certificates.'],
        ['name' => 'Admissions Office', 'text' => 'Applications, entrance exams and enrollment help.'],
        ['name' => 'Accounting Office', 'text' => 'Tuition, payments and statements of account.'],
        ['name' => 'Guidance Office', 'text' => 'Counseling and student support.'],
        ['name' => 'Library', 'text' => 'Books, research help and study spaces.'],
        ['name' => 'Clinic', 'text' => 'First aid and health services.'],
        ['name' => 'Office of Student Affairs', 'text' => 'Student organizations, activities and discipline.'],
        ['name' => 'Human Resources', 'text' => 'Hiring and employee concerns.'],
    ];
@endphp

@section('content')
    <x-page-header module="Administration" title="Offices" intro="Where to go for help on campus." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($offices as $office)
                <li class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="font-semibold text-indigo-950">{{ $office['name'] }}</h2>
                    <p class="mt-2 flex-1 text-sm text-slate-600">{{ $office['text'] }}</p>
                    <dl class="mt-4 space-y-1 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex gap-2"><dt class="text-slate-500">Location:</dt><dd class="text-slate-800">Building, room</dd></div>
                        <div class="flex gap-2"><dt class="text-slate-500">Email:</dt><dd class="text-slate-800">office email</dd></div>
                        <div class="flex gap-2"><dt class="text-slate-500">Hours:</dt><dd class="text-slate-800">Office hours</dd></div>
                    </dl>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

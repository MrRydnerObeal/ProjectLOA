@extends('layouts.app')

@section('title', 'University Services - Lyceum of Alabang')

@php
    $services = [
        ['title' => 'Student Portal', 'text' => 'View your grades, class schedule and account balance.', 'route' => 'login', 'cta' => 'Log in'],
        ['title' => 'Employee Portal', 'text' => 'Faculty and staff tools and records.', 'route' => 'login', 'cta' => 'Log in'],
        ['title' => 'Consultation', 'text' => 'Ask the school a question or book a consultation.', 'route' => 'services.consultation', 'cta' => 'Send a request'],
        ['title' => 'Entrance Exam Results', 'text' => 'Check your admission test result.', 'route' => 'admissions.test-results', 'cta' => 'Check result'],
        ['title' => 'Scholarships', 'text' => 'See available grants and discounts.', 'route' => 'admissions.scholarships', 'cta' => 'View scholarships'],
        ['title' => 'Campus Offices', 'text' => 'Find the right office for your concern.', 'route' => 'administration.offices', 'cta' => 'View offices'],
    ];
@endphp

@section('content')
    <x-page-header module="University Services" title="All Services" intro="Online services for students, parents and employees." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <li class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-indigo-950">{{ $service['title'] }}</h2>
                    <p class="mt-2 flex-1 text-sm text-slate-600">{{ $service['text'] }}</p>
                    <a href="{{ route($service['route']) }}"
                        class="mt-5 inline-block self-start rounded-md bg-indigo-900 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                        {{ $service['cta'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

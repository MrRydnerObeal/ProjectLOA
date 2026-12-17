@extends('layouts.app')

@section('title', 'Scholarships - Lyceum of Alabang')

@php
    // Sample list. Later AdmissionController passes $scholarships (Scholarship model).
    $scholarships = $scholarships ?? [
        ['name' => 'Academic Scholarship', 'benefit' => 'Discount on tuition', 'who' => 'Students with high grades'],
        ['name' => 'Athletic Scholarship', 'benefit' => 'Discount on tuition', 'who' => 'Varsity players'],
        ['name' => 'Sibling Discount', 'benefit' => 'Discount on tuition', 'who' => 'Families with two or more enrolled children'],
        ['name' => 'Government Grant', 'benefit' => 'Financial assistance', 'who' => 'Qualified students'],
    ];
@endphp

@section('content')
    <x-page-header module="Admissions" title="Scholarships" intro="Financial help so more students can study with us." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <div class="grid gap-6 sm:grid-cols-2">
            @foreach ($scholarships as $scholarship)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">{{ $scholarship['benefit'] }}</span>
                    <h2 class="mt-3 text-lg font-semibold text-indigo-950">{{ $scholarship['name'] }}</h2>
                    <p class="mt-1 text-sm text-slate-600">For: {{ $scholarship['who'] }}</p>
                    <p class="mt-3 text-sm text-slate-600">List the qualifications and how to apply here.</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection

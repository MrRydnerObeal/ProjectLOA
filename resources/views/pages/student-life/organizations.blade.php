@extends('layouts.app')

@section('title', 'Organizations - Lyceum of Alabang')

@php
    // Sample list. Later StudentLifeController passes $organizations (Organization model).
    $organizations = $organizations ?? [
        ['name' => 'Student Council', 'category' => 'Governance'],
        ['name' => 'Organization name', 'category' => 'Academic'],
        ['name' => 'Organization name', 'category' => 'Academic'],
        ['name' => 'Organization name', 'category' => 'Arts and Culture'],
        ['name' => 'Organization name', 'category' => 'Sports'],
        ['name' => 'Organization name', 'category' => 'Service'],
    ];
@endphp

@section('content')
    <x-page-header module="Student Life" title="Organizations" intro="Find your people: clubs and groups on campus." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($organizations as $organization)
                <li class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <x-photo :src="$organization['logo'] ?? null" :alt="$organization['name']" label="Logo" class="size-14 shrink-0 rounded-full text-xs" />
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">{{ $organization['category'] }}</p>
                        <h2 class="mt-1 font-semibold text-slate-900">{{ $organization['name'] }}</h2>
                        <p class="mt-1 text-sm text-slate-600">A short description of the organization.</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

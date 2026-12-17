@extends('layouts.app')

@section('title', 'Activities - Lyceum of Alabang')

@php
    // TODO content: replace with the school's real yearly activities and photos.
    $activities = [
        ['name' => 'Foundation Week', 'when' => 'Month'],
        ['name' => 'Intramurals', 'when' => 'Month'],
        ['name' => 'Recognition Day', 'when' => 'Month'],
        ['name' => 'Activity name', 'when' => 'Month'],
        ['name' => 'Activity name', 'when' => 'Month'],
        ['name' => 'Activity name', 'when' => 'Month'],
    ];
@endphp

@section('content')
    <x-page-header module="Student Life" title="Activities" intro="Events and traditions throughout the school year." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($activities as $activity)
                <li class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <x-photo :src="$activity['photo'] ?? null" :alt="$activity['name']" label="Activity photo" class="aspect-video w-full" />
                    <div class="p-6">
                        <p class="text-sm text-slate-500">{{ $activity['when'] }}</p>
                        <h2 class="mt-1 font-semibold text-slate-900">{{ $activity['name'] }}</h2>
                        <p class="mt-1 text-sm text-slate-600">Describe the activity here.</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

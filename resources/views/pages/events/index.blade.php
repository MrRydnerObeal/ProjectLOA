@extends('layouts.app')

@section('title', 'Events - Lyceum of Alabang')

@php
    // Sample list. Later NewsEventController passes $events (Event model, upcoming first).
    $events = $events ?? [
        ['slug' => 'sample-event-one', 'month' => 'JAN', 'day' => '15', 'title' => 'Event name', 'time' => '8:00 AM - 12:00 PM', 'place' => 'Venue'],
        ['slug' => 'sample-event-two', 'month' => 'FEB', 'day' => '02', 'title' => 'Event name', 'time' => '1:00 PM - 5:00 PM', 'place' => 'Venue'],
        ['slug' => 'sample-event-three', 'month' => 'FEB', 'day' => '20', 'title' => 'Event name', 'time' => 'Whole day', 'place' => 'Venue'],
        ['slug' => 'sample-event-four', 'month' => 'MAR', 'day' => '08', 'title' => 'Event name', 'time' => '9:00 AM', 'place' => 'Venue'],
    ];
@endphp

@section('content')
    <x-page-header module="News & Events" title="Events" intro="What's happening at Lyceum of Alabang." />

    <section class="mx-auto max-w-4xl px-4 py-12 sm:py-16">
        <ul class="space-y-4">
            @foreach ($events as $event)
                <li>
                    <a href="{{ route('events.show', $event['slug']) }}"
                        class="flex items-center gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-colors hover:border-indigo-300 focus-visible:outline-2 focus-visible:outline-indigo-700">
                        <span class="flex size-20 shrink-0 flex-col items-center justify-center rounded-xl bg-indigo-950 text-white">
                            <span class="text-xs font-semibold text-amber-300">{{ $event['month'] }}</span>
                            <span class="text-3xl font-bold leading-none">{{ $event['day'] }}</span>
                        </span>
                        <span class="flex-1">
                            <span class="block text-lg font-semibold text-slate-900">{{ $event['title'] }}</span>
                            <span class="mt-1 block text-sm text-slate-600">{{ $event['time'] }} &middot; {{ $event['place'] }}</span>
                        </span>
                        <span class="hidden text-indigo-800 sm:block" aria-hidden="true">&rarr;</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

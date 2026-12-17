@extends('layouts.app')

{{-- One event. Reached from /events/{slug}; later NewsEventController passes the real $event. --}}
@php
    $event = $event ?? [
        'title' => (string) str($slug ?? 'event')->headline(),
        'date' => 'Month 1, 2027',
        'time' => 'Start time - End time',
        'place' => 'Venue',
        'audience' => 'Who can join',
        'body' => ['Describe the event here.', 'Add the program, reminders and contact person.'],
    ];
@endphp

@section('title', $event['title'] . ' - Lyceum of Alabang')

@section('content')
    <x-page-header module="Events" :title="$event['title']" />

    <section class="mx-auto grid max-w-6xl gap-12 px-4 py-12 sm:py-16 lg:grid-cols-[1fr_20rem]">
        <article>
            <x-photo :src="$event['image'] ?? null" :alt="$event['title']" label="Event photo" class="aspect-video w-full rounded-2xl" />
            <div class="mt-8 space-y-5 leading-relaxed text-slate-700">
                @foreach ($event['body'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </article>

        <aside class="lg:sticky lg:top-6 lg:self-start">
            <dl class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @foreach (['Date' => $event['date'], 'Time' => $event['time'], 'Venue' => $event['place'], 'Open to' => $event['audience']] as $label => $value)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
            <a href="{{ route('events.index') }}" class="mt-6 inline-block font-semibold text-indigo-800 hover:underline"><span aria-hidden="true">&larr;</span> Back to all events</a>
        </aside>
    </section>
@endsection

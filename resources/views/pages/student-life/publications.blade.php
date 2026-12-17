@extends('layouts.app')

@section('title', 'Publications - Lyceum of Alabang')

@php
    // TODO content: replace with the real student publications.
    $publications = [
        ['name' => 'Official student newspaper', 'type' => 'Newspaper'],
        ['name' => 'Literary folio', 'type' => 'Literary'],
        ['name' => 'Yearbook', 'type' => 'Yearbook'],
    ];
@endphp

@section('content')
    <x-page-header module="Student Life" title="Publications" intro="Student voices in print and online." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($publications as $publication)
                <li class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <x-photo :src="$publication['cover'] ?? null" :alt="$publication['name']" label="Cover" class="aspect-[3/4] w-full" />
                    <div class="p-6">
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">{{ $publication['type'] }}</p>
                        <h2 class="mt-1 text-lg font-semibold text-slate-900">{{ $publication['name'] }}</h2>
                        <p class="mt-2 text-sm text-slate-600">Describe the publication and how to join its staff.</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

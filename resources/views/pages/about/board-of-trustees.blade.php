@extends('layouts.app')

@section('title', 'Board of Trustees - Lyceum of Alabang')

@php
    // TODO content: replace with the real names, positions and photos (put photos in public/images/).
    $trustees = [
        ['name' => 'Name', 'position' => 'Chairman of the Board'],
        ['name' => 'Name', 'position' => 'Vice Chairman'],
        ['name' => 'Name', 'position' => 'Corporate Secretary'],
        ['name' => 'Name', 'position' => 'Treasurer'],
        ['name' => 'Name', 'position' => 'Member'],
        ['name' => 'Name', 'position' => 'Member'],
        ['name' => 'Name', 'position' => 'Member'],
        ['name' => 'Name', 'position' => 'Member'],
    ];
@endphp

@section('content')
    <x-page-header module="About Us" title="Board of Trustees" intro="The people who guide the direction of the school." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($trustees as $trustee)
                <li class="overflow-hidden rounded-2xl border border-slate-200 bg-white text-center shadow-sm">
                    <x-photo :src="$trustee['photo'] ?? null" :alt="$trustee['name']" label="Photo" class="aspect-square w-full" />
                    <div class="p-5">
                        <p class="font-semibold text-slate-900">{{ $trustee['name'] }}</p>
                        <p class="mt-1 text-sm text-indigo-800">{{ $trustee['position'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

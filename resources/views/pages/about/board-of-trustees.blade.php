@extends('layouts.about')

@php
    // To add a portrait, put the file in public/images/trustees/ and set 'photo' => 'images/trustees/danilo-ayap.jpg'.
    $trustees = [
        ['name' => 'Dr. Danilo V. Ayap', 'position' => 'Chairman', 'photo' => null],
        ['name' => 'Ms. Faith Ayap-Aquino', 'position' => 'President', 'photo' => null],
        ['name' => 'Engr. Fritzgerard M. Ayap', 'position' => 'Vice President', 'photo' => null],
        ['name' => 'Ms. Norma M. Ayap', 'position' => 'Vice President for Basic Education', 'photo' => null],
        ['name' => 'Ms. Hazelgrace M. Ayap', 'position' => 'Vice President for Finance', 'photo' => null],
    ];
@endphp

@section('about-content')
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
        <h2 class="text-center text-xl font-bold tracking-tight text-indigo-950 sm:text-2xl">
            LYCEUM OF ALABANG, INC.
            <span class="block text-base font-semibold tracking-[0.2em] text-amber-700 sm:text-lg">BOARD OF TRUSTEES</span>
        </h2>
        <div class="mx-auto mt-4 h-1 w-12 rounded-full bg-amber-400"></div>

        {{-- 2 per row on phones and tablets, 3 then 2 (centered) on large screens. --}}
        <ul class="mt-10 flex flex-wrap justify-center gap-x-6 gap-y-10">
            @foreach ($trustees as $trustee)
                <li class="w-[calc(50%-0.75rem)] text-center lg:w-[calc(33.333%-1rem)]">
                    <x-photo :src="$trustee['photo'] ? asset($trustee['photo']) : null" :alt="$trustee['name']" label="Photo"
                        class="mx-auto aspect-square w-28 rounded-full ring-4 ring-amber-400 ring-offset-4 sm:w-36" />
                    <p class="mt-5 font-semibold text-slate-900">{{ $trustee['name'] }}</p>
                    <p class="mt-1 text-sm text-indigo-800">{{ $trustee['position'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

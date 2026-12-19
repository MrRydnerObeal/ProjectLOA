@extends('layouts.app')

@section('title', 'Admin and Offices - Lyceum of Alabang')

@php
    // Official office names and their pages live in resources/data/admin-offices.php.
    ['Administration' => $administration, 'Offices' => $offices] = require resource_path('data/admin-offices.php');

    $row = 'group flex flex-1 items-center justify-between gap-6 px-6 py-4 transition-colors duration-150 focus-visible:outline-2 focus-visible:-outline-offset-4 sm:px-8';
    $arrow = 'size-5 shrink-0 transition-transform duration-200 ease-out group-hover:translate-x-1 motion-reduce:transition-none motion-reduce:group-hover:translate-x-0';
@endphp

@section('content')
    <x-academics.hero module="Admin and Offices" title="Admin and Offices" intro="Where to go for help on campus." />

    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:py-16 lg:grid-cols-2 lg:gap-6">
        <section aria-labelledby="administration-title" class="flex flex-col border-t-[3px] border-amber-400 bg-indigo-950 text-white">
            <h2 id="administration-title" class="px-6 pt-7 pb-5 font-display text-[1.75rem] leading-none font-semibold sm:px-8 sm:text-[2rem]">Administration</h2>

            {{-- On desktop the rows stretch so both columns end on the same line. --}}
            <ul class="flex flex-1 flex-col divide-y divide-white/15 border-t border-white/15">
                @foreach ($administration as $office => $route)
                    <li class="flex flex-1 flex-col">
                        <a href="{{ route($route) }}" class="{{ $row }} hover:bg-white/10 focus-visible:outline-amber-400 active:bg-white/15">
                            {{-- "Office of the" repeats on every row, so it is set quieter than the part that differs. --}}
                            <span class="font-display text-xl leading-snug font-semibold text-pretty"><span class="font-medium text-indigo-200">Office of the</span> {{ Str::after($office, 'Office of the ') }}</span>
                            <x-academics.icon name="arrow" class="{{ $arrow }} text-amber-400" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

        <section aria-labelledby="offices-title" class="flex flex-col border border-t-[3px] border-slate-200 border-t-amber-400 bg-white">
            <h2 id="offices-title" class="px-6 pt-7 pb-5 font-display text-[1.75rem] leading-none font-semibold text-indigo-950 sm:px-8 sm:text-[2rem]">Offices</h2>

            <ul class="flex flex-1 flex-col divide-y divide-slate-200 border-t border-slate-200">
                @foreach ($offices as $office => $route)
                    <li class="flex flex-1 flex-col">
                        <a href="{{ route($route) }}" class="{{ $row }} text-base leading-snug font-medium text-slate-800 hover:bg-stone-100 hover:text-indigo-950 focus-visible:outline-indigo-700 active:bg-stone-200">
                            <span class="text-pretty">{{ $office }}</span>
                            <x-academics.icon name="arrow" class="{{ $arrow }} text-amber-600" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection

@extends('layouts.about')

@php
    // Path inside public/. Swap for a dedicated seal image (e.g. 'images/loa-seal.png') when one is available.
    $sealImage = 'images/loa-logo.png';

    $elements = [
        ['name' => 'ATOM', 'text' => 'represents the sciences as a vital tool for development;'],
        ['name' => 'GEAR and LIGHTNING', 'text' => 'for power;'],
        ['name' => 'OPEN BOOK with TORCH', 'text' => 'in the center represents the original purpose of guided education.'],
        ['name' => 'pair of Laurels', 'text' => 'around the shield, bearing the name of the school, signifying distinction of honor.'],
        ['name' => 'PARENT with THREE CHILDREN', 'text' => 'portrays Lyceum of Alabang as a family-centered school.'],
    ];
@endphp

@section('about-content')
    <article class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm sm:p-10">
        <img src="{{ asset($sealImage) }}" alt="The Lyceum of Alabang seal: a gold and green shield marked 2003, framed by laurel wreaths"
            class="mx-auto w-56 max-w-full rounded-full shadow-xl ring-4 ring-amber-400 sm:w-72">

        <h2 class="mt-8 text-2xl font-bold tracking-tight text-indigo-950">The Lyceum of Alabang Seal</h2>
        <div class="mx-auto mt-3 h-1 w-12 rounded-full bg-amber-400"></div>

        <p class="mx-auto mt-6 max-w-2xl leading-relaxed text-slate-700">
            The Lyceum of Alabang logo exemplifies the institutional view of education. The shield serves as a hold statement of the role that Lyceum of Alabang has chosen, both as guardian and champion of the highest ideals of education. The face of the shield bears the following:
            @foreach ($elements as $element)
                The <strong class="text-indigo-950">{{ $element['name'] }}</strong> {{ $element['text'] }}
            @endforeach
        </p>
    </article>
@endsection

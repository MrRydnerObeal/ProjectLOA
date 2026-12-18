@extends('layouts.about')

@php
    // TODO content: paste the official lyrics. One string per line; each block is one stanza.
    $stanzaOne = ['We are proud of you Alma Mater', 'Lyceum of Alabang', 'Bearer of knowledge and goodness of love', 'that we can share with our countrymen'];
    $refrain = ['Lyceum of Alabang', 'The name we will remember', 'We’re raising your banner on high', 'For better life and noble one.'];
    $stanzaTwo = ['Let us sing the song of God’s glory', 'With all our dignity', 'Sharing moment with everyone', 'And make believe the joyful one.', 'Repeat Refrain', 'For better life and noble one. (2x)'];

    $videoId = 'NTdfRhXOukM';
    $videoTitle = 'Lyceum of Alabang Hymn with Vocal Guide and Lyrics';
@endphp

@section('about-content')
    <article class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm sm:p-10">
        <h2 class="text-2xl font-bold tracking-[0.2em] text-indigo-950 sm:text-3xl">LYCEUM HYMN</h2>
        <p class="mt-2 text-sm italic text-slate-600">Lyrics and Composition by Dr. Adelito T. Ancheta</p>
        <div class="mx-auto mt-4 h-1 w-12 rounded-full bg-amber-400"></div>

        <div class="mt-8 space-y-8 text-base leading-loose text-slate-800 sm:text-lg">
            <section>
                <h3 class="text-xs font-bold uppercase tracking-wider text-amber-700">I</h3>
                <p class="mt-2">{!! implode('<br>', array_map('e', $stanzaOne)) !!}</p>
            </section>

            <section class="rounded-xl bg-indigo-50 px-4 py-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-amber-700">Refrain</h3>
                <p class="mt-2 font-semibold text-indigo-950">{!! implode('<br>', array_map('e', $refrain)) !!}</p>
            </section>

            <section>
                <h3 class="text-xs font-bold uppercase tracking-wider text-amber-700">II</h3>
                <p class="mt-2">{!! implode('<br>', array_map('e', $stanzaTwo)) !!}</p>
            </section>

        </div>
    </article>

    <section class="mt-6" aria-labelledby="hymn-video-title">
        <h2 id="hymn-video-title" class="text-lg font-bold text-indigo-950">{{ $videoTitle }}</h2>
        <div class="mt-3 aspect-video w-full overflow-hidden rounded-2xl bg-indigo-950 shadow-sm">
            <iframe class="size-full" src="https://www.youtube.com/embed/{{ $videoId }}?start=3" title="{{ $videoTitle }}"
                loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen></iframe>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Degree-Granting Colleges and Departments - Lyceum of Alabang')

@php
    // Names, people and programs come from resources/data/colleges/ exactly as each college supplied them.
    $colleges = require resource_path('data/colleges.php');

    // College logos (file, width, height), in public/images/Academics/Colleges and Departments/. This page's own set.
    // The psychology logo stands for Arts and Sciences: BS Psychology is that college's only program.
    $logos = [
        'arts-and-sciences' => ['PYSCHOLOGY LOGO.png', 1024, 1024],
        'accountancy' => ['ACCOUNTANCY LOGO.png', 1024, 1024],
        'business-administration' => ['COLLEGE OF BUSINESS MANAGEMENT LOGO.png', 992, 1002],
        'computer-studies' => ['COMPUTER STUDIES LOGO.png', 1024, 1024],
        'customs-administration' => ['CUSTOMS ADMINISTRATION LOGO.png', 992, 993],
        'criminal-justice' => ['CRIMINAL JUSTICE.png', 992, 1000],
        'education' => ['COLLEGE OF EDUCATION LOGO.png', 1015, 992],
        'engineering' => ['COLLEGE OF ENGINEERING LOGO.png', 992, 993],
        'real-estate-management' => ['COLLEGE OF REAL ESTATE MANAGEMENT LOGO.png', 1024, 966],
        'tourism-and-hospitality-management' => ['COLLEGE OF TOURISM AND HOSPITALITY MANAGEMENT LOGO.png', 1004, 992],
    ];

    $focusRing = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
@endphp

@push('head')
    <link href="https://fonts.bunny.net/css?family=crimson-pro:500,600,700" rel="stylesheet">
@endpush

@section('content')
    {{-- Same photo banner as the other Academics pages, without the seal, title and intro. --}}
    <div class="relative isolate flex h-40 items-center overflow-hidden bg-indigo-950 sm:h-56 lg:h-64">
        <img src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[center_70%]">
        <div class="absolute inset-0 -z-10 bg-indigo-950/80"></div>
        <nav aria-label="Breadcrumb" class="mx-auto w-full max-w-[90rem] px-4 text-xs font-medium tracking-[0.14em] text-indigo-200 uppercase sm:text-sm">
            <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                <li><a href="{{ route('home') }}" class="underline-offset-4 hover:text-white hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">Home</a></li>
                <li aria-hidden="true" class="text-indigo-300/70">/</li>
                <li>Academics</li>
            </ol>
        </nav>
    </div>

    <section aria-labelledby="colleges-title" class="bg-white">
        <div class="border-t-[3px] border-amber-400 bg-black px-4 py-4 sm:py-5">
            <h1 id="colleges-title" class="text-center font-display text-xl leading-tight font-semibold tracking-wide text-balance text-white sm:text-2xl lg:text-[1.75rem]">DEGREE-GRANTING COLLEGES AND DEPARTMENTS</h1>
        </div>

        {{-- Flex rather than grid, so a last row that is not full stays centered. --}}
        <ul class="mx-auto flex max-w-6xl flex-wrap justify-center gap-y-10 px-2 py-12 sm:gap-y-14 sm:px-4 sm:py-16">
            @foreach ($colleges as $slug => $college)
                @php [$file, $width, $height] = $logos[$slug]; @endphp
                <li id="{{ Str::slug($college['name']) }}" class="w-1/2 scroll-mt-32 px-2 sm:px-4 lg:w-1/4">
                    <a href="{{ route($college['route']) }}" data-college-logo="{{ $slug }}"
                        class="group mx-auto flex max-w-60 flex-col items-center rounded-sm text-center {{ $focusRing }}">
                        <img src="{{ asset('images/Academics/Colleges%20and%20Departments/' . rawurlencode($file)) }}" alt="" width="{{ $width }}" height="{{ $height }}"
                            class="size-32 object-contain transition-transform duration-200 ease-out group-hover:scale-105 motion-reduce:transition-none sm:size-44 lg:size-48">
                        <span class="mt-5 text-[0.9375rem] leading-snug font-semibold text-balance text-indigo-950 underline-offset-4 group-hover:underline group-hover:decoration-amber-400 group-hover:decoration-2 sm:text-base">{{ $college['name'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

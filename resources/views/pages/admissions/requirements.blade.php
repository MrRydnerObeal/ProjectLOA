@extends('layouts.app')

@section('title', 'Requirements - Lyceum of Alabang')

@php
    // TODO content: confirm each list with the Admissions Office.
    $groups = [
        'New Students' => [
            'Accomplished application form',
            'PSA birth certificate (photocopy)',
            'Report card (Form 138) from the last school attended',
            'Certificate of good moral character',
            '2x2 ID photos',
        ],
        'Transferees' => [
            'Accomplished application form',
            'PSA birth certificate (photocopy)',
            'Transcript of records or certificate of grades',
            'Honorable dismissal / transfer credentials',
            'Certificate of good moral character',
            '2x2 ID photos',
        ],
        'Returning Students' => [
            'Accomplished re-admission form',
            'Clearance from the last term attended',
        ],
        'Foreign Students' => [
            'Accomplished application form',
            'Passport and valid visa (photocopy)',
            'School records with official translation if needed',
            'Other documents required by the school',
        ],
    ];
@endphp

@section('content')
    <x-page-header module="Admissions" title="Requirements" intro="Documents to prepare before you apply." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($groups as $group => $items)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-indigo-950">{{ $group }}</h2>
                    <ul class="mt-4 space-y-2">
                        @foreach ($items as $item)
                            <li class="flex gap-3 text-sm text-slate-700">
                                <span class="mt-0.5 font-bold text-emerald-700" aria-hidden="true">&check;</span>{{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <p class="mt-8 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            Bring the original documents for checking. Requirements may change, so please confirm with the Admissions Office.
        </p>
    </section>
@endsection

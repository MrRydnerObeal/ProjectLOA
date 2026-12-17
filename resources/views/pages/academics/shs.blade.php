@extends('layouts.app')

@section('title', 'Senior High School - Lyceum of Alabang')

@php
    // TODO content: keep only the strands the school offers.
    $strands = [
        ['code' => 'STEM', 'name' => 'Science, Technology, Engineering and Mathematics'],
        ['code' => 'ABM', 'name' => 'Accountancy, Business and Management'],
        ['code' => 'HUMSS', 'name' => 'Humanities and Social Sciences'],
        ['code' => 'GAS', 'name' => 'General Academic Strand'],
        ['code' => 'TVL', 'name' => 'Technical-Vocational-Livelihood'],
    ];
@endphp

@section('content')
    <x-page-header module="Academics" title="Senior High School" intro="Grades 11 and 12: choose the strand that fits your goals." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <x-section-title title="Strands Offered" />
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($strands as $strand)
                <x-info-card :eyebrow="$strand['code']" :title="$strand['name']">
                    Describe what students learn in this strand and where it can lead.
                </x-info-card>
            @endforeach
        </div>

        @include('pages.academics._apply-cta')
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Offerings - Lyceum of Alabang')

@php
    $offerings = [
        ['level' => 'Basic Education', 'what' => 'Preschool, Elementary and Junior High School', 'route' => 'academics.basic-education'],
        ['level' => 'Senior High School', 'what' => 'Grades 11 and 12, by strand', 'route' => 'academics.shs'],
        ['level' => 'Technical-Vocational', 'what' => 'Short courses with certification', 'route' => 'academics.tech-voc'],
        ['level' => 'College', 'what' => 'Bachelor\'s degree programs', 'route' => 'academics.college'],
    ];
@endphp

@section('content')
    <x-page-header module="Admissions" title="Offerings" intro="Everything you can enroll in at Lyceum of Alabang." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <div class="grid gap-6 sm:grid-cols-2">
            @foreach ($offerings as $offering)
                <x-info-card :href="route($offering['route'])" eyebrow="Level" :title="$offering['level']">
                    {{ $offering['what'] }}
                </x-info-card>
            @endforeach
        </div>
    </section>
@endsection

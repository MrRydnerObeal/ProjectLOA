@extends('layouts.app')

@section('title', 'Basic Education - Lyceum of Alabang')

@php
    // TODO content: keep only the levels the school offers and describe each one.
    $levels = [
        ['name' => 'Preschool', 'grades' => 'Nursery and Kindergarten', 'text' => 'Describe the preschool program here.'],
        ['name' => 'Elementary', 'grades' => 'Grades 1 to 6', 'text' => 'Describe the elementary program here.'],
        ['name' => 'Junior High School', 'grades' => 'Grades 7 to 10', 'text' => 'Describe the junior high program here.'],
    ];
@endphp

@section('content')
    <x-page-header module="Academics" title="Basic Education" intro="Building strong foundations from the early years." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($levels as $level)
                <x-info-card :eyebrow="$level['grades']" :title="$level['name']">{{ $level['text'] }}</x-info-card>
            @endforeach
        </div>

        @include('pages.academics._apply-cta')
    </section>
@endsection

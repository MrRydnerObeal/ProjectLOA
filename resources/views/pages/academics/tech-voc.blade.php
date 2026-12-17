@extends('layouts.app')

@section('title', 'Tech-Voc - Lyceum of Alabang')

@php
    // TODO content: replace with the real tech-voc courses, their duration and certification.
    $courses = [
        ['name' => 'Course name', 'duration' => 'Duration', 'cert' => 'Certification'],
        ['name' => 'Course name', 'duration' => 'Duration', 'cert' => 'Certification'],
        ['name' => 'Course name', 'duration' => 'Duration', 'cert' => 'Certification'],
        ['name' => 'Course name', 'duration' => 'Duration', 'cert' => 'Certification'],
    ];
@endphp

@section('content')
    <x-page-header module="Academics" title="Technical-Vocational" intro="Hands-on courses that prepare you for work." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-semibold">Course</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Duration</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Certification</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($courses as $course)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $course['name'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $course['duration'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $course['cert'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('pages.academics._apply-cta')
    </section>
@endsection

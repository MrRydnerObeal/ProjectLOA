@extends('layouts.app')

@section('title', 'Departments - Lyceum of Alabang')

@php
    // Sample list. Later AcademicController passes $departments (Department model).
    // Each college's id comes from its name, so the navbar's Academics links can jump to it.
    $departments = $departments ?? collect([
        'College of Arts and Sciences',
        'College of Accountancy',
        'College of Business Administration',
        'College of Computer Studies',
        'College of Customs Administration',
        'College of Criminal Justice',
        'College of Education',
        'College of Engineering',
        'College of Real Estate Management',
        'College of Tourism and Hospitality Management',
    ])->map(fn ($name) => ['name' => $name, 'head' => 'Name of dean'])->all();
@endphp

@section('content')
    <x-academics.department title="Departments" intro="Our colleges and the programs they run." :cta="false">
        {{-- Colleges with their own page link to it; the rest keep their anchor for the navbar links. --}}
        @php $collegePages = ['College of Arts and Sciences' => 'academics.arts-and-sciences', 'College of Accountancy' => 'academics.accountancy', 'College of Business Administration' => 'academics.business-administration', 'College of Computer Studies' => 'academics.computer-studies', 'College of Customs Administration' => 'academics.customs-administration', 'College of Criminal Justice' => 'academics.criminal-justice', 'College of Education' => 'academics.education', 'College of Engineering' => 'academics.engineering', 'College of Real Estate Management' => 'academics.real-estate-management', 'College of Tourism and Hospitality Management' => 'academics.tourism-and-hospitality-management']; @endphp
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($departments as $department)
                @php $page = $collegePages[$department['name']] ?? null; @endphp
                <li id="{{ Str::slug($department['name']) }}" class="scroll-mt-28 [&:target>*]:ring-2 [&:target>*]:ring-amber-400">
                    <x-academics.card :href="$page ? route($page) : null" :title="$department['name']" :level="2">
                        <p class="text-sm">Head: {{ $department['head'] }}</p>
                        @isset($department['programs'])
                            <p class="mt-4 inline-block bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">
                                {{ $department['programs'] }} {{ Str::plural('program', $department['programs']) }}
                            </p>
                        @endisset
                    </x-academics.card>
                </li>
            @endforeach
        </ul>
    </x-academics.department>
@endsection

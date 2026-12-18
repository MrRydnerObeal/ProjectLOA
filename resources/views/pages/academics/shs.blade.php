@extends('layouts.app')

@section('title', 'Senior High School - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it.
    $vision = 'The Lyceum of Alabang – Basic Education Department aspires to become one of the leading providers of learner’s preparedness towards the utmost level of social, moral, and academic competitiveness to successfully contribute to the glocal community.';

    $mission = 'Our goal is to demonstrate, develop, and promote the formation of knowledge that elevates competitive skills and values through a nurturing environment, learner-oriented pedagogies, and outcome-based methodologies to produce responsible and dynamic individuals.';

    $contacts = [
        ['name' => 'DR. RODRIGO P. CALAPAN, LPT', 'role' => 'Principal, Senior High School', 'email' => 'rodrigo@lyceumalabang.edu.ph'],
        ['name' => 'MS. VIRGINIA SANTOS, LPT', 'role' => 'Vice Principal, Grade 12', 'email' => 'virginia@lyceumalabang.edu.ph'],
        ['name' => 'MS. FRENCEE ANNE RIVERA, LPT', 'role' => 'Vice Principal, Grade 11', 'email' => 'fa.rivera.shs@lyceumalabang.edu.ph'],
    ];

    $social = [
        'name' => 'Lyceum of Alabang – Senior High School',
        'url' => 'https://www.facebook.com/LyceumOfAlabang',
    ];

    // Each strand: code, then name. Shown as "CODE – Name".
    $academicTrack = [
        ['ABM', 'Accountancy, Business and Management'],
        ['GAS', 'General Academic Strand'],
        ['HUMSS', 'Humanities and Social Sciences'],
        ['STEM', 'Science, Technology, Engineering, and Mathematics'],
    ];

    $tvlTrack = [
        [
            'code' => 'HE', 'name' => 'Home Economics',
            'courses' => [
                'Front Office Servicing NC II',
                'Food and Beverages Services NC II',
                'Tour Guiding Services NC II',
                'Cookery NC II',
                'Travel Services NC II',
                'Bookkeeping NC II',
                'Tourism Promotion NC II',
                'Caregiving NC II',
                'Bartending NC II',
                'Housekeeping NC II',
            ],
        ],
        [
            'code' => 'ICT', 'name' => 'Information and Communication Technology',
            'courses' => [
                'Computer Systems Servicing NC II',
                'Computer Programming NC IV (Java, .net, C++, C#, Oracle)',
                'Computer Center Services NC II',
                'Technical Drafting NC II',
                'Illustration NC II',
                'Visual Graphics Design NC II',
                '2D Animation NC II',
                '3D Animation NC II',
                'Game Development NC II',
            ],
        ],
        [
            'code' => 'IA', 'name' => 'Industrial Arts',
            'courses' => [
                'Automotive Servicing NC I & II',
                'Electronics Products Assembly and Servicing NC II',
                'Shielded Metal Arc Welding NC I & II',
                'Refrigeration & Air-Conditioning NC II',
                'Electrical Installation & Maintenance NC II',
            ],
        ],
    ];

@endphp

@section('content')
    <x-academics.department title="SENIOR HIGH SCHOOL DEPARTMENT" logo
        :sections="['vision' => 'VISION', 'mission' => 'MISSION', 'contact' => 'CONTACT DETAILS', 'social' => 'SOCIAL MEDIA PAGE', 'programs' => 'PROGRAMS']">

        <x-academics.section id="vision" title="VISION" icon="vision">
            <x-academics.statement :text="$vision" />
        </x-academics.section>

        <x-academics.section id="mission" title="MISSION" icon="mission">
            <x-academics.statement :text="$mission" />
        </x-academics.section>

        <x-academics.section id="contact" title="CONTACT DETAILS" icon="contact">
            <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc 113 | 118" />
        </x-academics.section>

        <x-academics.section id="social" title="SOCIAL MEDIA PAGE" icon="social">
            <x-academics.social :name="$social['name']" :url="$social['url']" show-url url-label="Facebook link:" />
        </x-academics.section>

        <x-academics.section id="programs" title="PROGRAMS" icon="programs">
            <h3 class="font-display text-2xl font-semibold text-indigo-950">Academic Track</h3>
            <ul class="mt-5 grid border-t border-slate-200 sm:grid-cols-2">
                @foreach ($academicTrack as [$code, $name])
                    <li class="flex items-baseline gap-4 border-b border-slate-200 py-4 sm:odd:pr-6 sm:even:border-l sm:even:pl-6">
                        <span class="w-[5.5rem] shrink-0 font-display text-2xl font-semibold text-indigo-950">{{ $code }}</span>
                        <span class="text-slate-700">– {{ $name }}</span>
                    </li>
                @endforeach
            </ul>

            <h3 class="mt-12 font-display text-2xl font-semibold text-indigo-950">Technical-Vocational Livelihood Track</h3>
            <div class="mt-5 grid gap-6 lg:grid-cols-3">
                @foreach ($tvlTrack as $strand)
                    <div class="border border-slate-200 bg-white">
                        <div class="border-t-[3px] border-amber-400 px-5 pt-5 pb-4">
                            <p class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                                <span class="font-display text-3xl leading-none font-semibold text-indigo-950">{{ $strand['code'] }}</span>
                                <span class="text-sm font-medium text-slate-600">– {{ $strand['name'] }}</span>
                            </p>
                        </div>
                        <ul class="divide-y divide-slate-100 border-t border-slate-200 px-5 text-[0.95rem] text-slate-700">
                            @foreach ($strand['courses'] as $course)
                                <li class="py-2.5">{{ $course }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </x-academics.section>
    </x-academics.department>
@endsection

@extends('layouts.app')

@section('title', 'College of Tourism and Hospitality Management - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it.
    // Vision and Mission were supplied as "." only: shown as supplied until the department sends them.
    $vision = '.';

    $mission = '.';

    $contacts = [
        ['name' => 'MR. IVAN Z. POCDOLACION', 'role' => 'Program Chair, BSHM', 'email' => 'yo.pangilinan.college@lyceumalabang.edu.ph'],
        ['name' => 'MR. YGIE ONIN PANGILINAN', 'role' => 'OIC Program Chair, BSTM', 'email' => 'yo.pangilinan.college@lyceumalabang.edu.ph'],
    ];

    $socials = [
        'College Of Tourism and Hospitality Management- Lyceum Of Alabang',
    ];

    // Both programs were supplied with the same PEO items.
    $peos = [
        'have career progression in their field of specialization;',
        'demonstrate globally competitive skills and Lycean values; and',
        'engage in community and/or national development.',
    ];

    $programs = [
        [
            'name' => 'BACHELOR OF SCIENCE IN HOSPITALITY MANAGEMENT',
            'numbered' => false, // the supplied lists carry no numbers
            'peoIntro' => 'Three to five years after graduation, the BS in Hospitality Management alumni shall:',
            'peos' => $peos,
            'piloIntro' => 'At the completion of the BS in Hospitality Management program, the students are expected to:',
            'pilos' => [
                'Apply core business concepts and operational skills relevant to the various sectors of the hospitality industry, including hotel, restaurant, events and tourism management.',
                'Demonstrate effective leadership, teamwork, and professional behavior in diverse hospitality settings, modeling ethical practices and responsible decision-making.',
                'Communicate proficiently in both oral and written forms, using industry-appropriate language to interact with guests, colleagues, and stakeholders.',
                'Analyze problems and make informed decisions using critical thinking, problem – solving strategies and appropriate technology.',
                'Exhibit awareness of and sensitivity to cultural diversity, social responsibility, and ethical considerations in the global hospitality context.',
                'Integrate theoretical knowledge with practical skills through hands-on experiences, internships, and industry engagement to address real-world challenges in hospitality management.',
                'Demonstrate entrepreneurial skills and innovative thinking to identify, develop, and manage hospitality-related business opportunities.',
                'Advocate for sustainable practices and corporate social responsibility in hospitality operations to contribute positively to the community and environment.',
            ],
        ],
        [
            'name' => 'BACHELOR OF SCIENCE IN TOURISM MANAGEMENT',
            'numbered' => false,
            'peoIntro' => 'Three to five years after graduation, the BS in Tourism Management alumni shall:',
            'peos' => $peos,
            'piloIntro' => 'At the completion of the BS in Tourism Management program, the students are expected to:',
            'pilos' => [
                'Demonstrate up – to – date knowledge, skills, and competencies required for effective practice in the tourism profession, including travel operations, tour services and event (MICE) management.',
                'Plan, develop, and evaluate tourism sites, attractions, and marketing programs, arranging required travel services in accordance with global industry standards.',
                'Utilize information technology and computerized reservation systems responsibly and skillfully to ensure efficient tourism operations.',
                'Perform administrative, managerial, and human capital development functions in tourism – oriented organizations, including financial management and risk mitigation',
                'Communicate proficiently in oral and written forms, using industry – appropriate language to serve clients and collaborate with colleagues and stakeholders.',
                'Analyze situations, identify problems, and formulate solutions using critical thinking and problem-solving strategies, applying these in diverse tourism contexts.',
                'Exhibit ethical practices, social responsibility, and appreciation for Filipino hospitality and culture while remaining open to global influences and diversity.',
                'Undertake and produce research studies, such as business plans, feasibility studies, and tourism master plans, contributing to the development of the tourism industry.',
                'Engage in continuous professional growth and lifelong learning to adapt to the evolving demands of the tourism sector',
                'Collaborate effectively with various stakeholders to formulate community development programs and promote sustainable tourism practices',
            ],
        ],
    ];
@endphp

@section('content')
    {{-- No seal in the banner until the college has its own logo. --}}
    <x-academics.department title="COLLEGE OF TOURISM AND HOSPITALITY MANAGEMENT"
        :sections="['vision' => 'VISION', 'mission' => 'MISSION', 'contact' => 'CONTACT DETAILS', 'social' => 'SOCIAL MEDIA PAGE', 'programs' => 'PROGRAMS']">

        <x-academics.section id="vision" title="VISION" icon="vision">
            <x-academics.statement :text="$vision" />
        </x-academics.section>

        <x-academics.section id="mission" title="MISSION" icon="mission">
            <x-academics.statement :text="$mission" />
        </x-academics.section>

        <x-academics.section id="contact" title="CONTACT DETAILS" icon="contact">
            <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc" />
        </x-academics.section>

        <x-academics.section id="social" title="SOCIAL MEDIA PAGE" icon="social">
            <div class="grid max-w-2xl gap-3">
                @foreach ($socials as $name)
                    <x-academics.social :name="$name" />
                @endforeach
            </div>
        </x-academics.section>

        <x-academics.section id="programs" title="PROGRAMS" icon="programs">
            <div class="space-y-8">
                @foreach ($programs as $program)
                    <x-academics.program :program="$program" />
                @endforeach
            </div>
        </x-academics.section>
    </x-academics.department>
@endsection

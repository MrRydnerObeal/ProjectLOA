@extends('layouts.app')

@section('title', 'College of Education - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it.
    $vision = [
        'The LOA College of Education is a developer and nurturer of teachers and committed to serving students, God and the country.',
        'The LOA College of Education envisions to being the center of excellence in the development of teachers’ personal and professional growth with the intention of quality performance who are committed to serve God, students, community and country.',
    ];

    $mission = [
        'Ensure holistic academic education that fosters teaches’ balanced perspective of their role in building a God fearing, active, productive and responsible society.',
        'The College of Education ensure a holistic academic education that provides dynamic and appropriate institutional strategies and nurture the teaching and learning process to innovation and quality teaching.',
    ];

    $contacts = [
        ['name' => 'DR. TERESITA DUNHAM ', 'role' => 'Dean, Education', 'email' => 't.dunham.college@lyceumalabang.edu.ph'],
    ];

    $socials = [
        'Young Educators Of Lycean Society – LOA',
    ];

    // Both programs were supplied with the same PEO items and the same PILO list.
    $peos = [
        'have career progression in their field of specialization;',
        'demonstrate globally competitive skills and Lycean values; and',
        'engage in community and/or national development.',
    ];

    $pilos = [
        'Articulate the rootedness of education in philosophical, socio-cultural, historical, psychological, and political.',
        'Demonstrate mastery of the subject matter/discipline.',
        'Facilitate learning using a wide range of teaching methodologies and delivery modes appropriate to specific learners and their environments.',
        'Develop innovative curricula, instructional plans, teaching approaches, and resources for diverse learners.',
        'Practice professional and ethical teaching standards sensitive to the local, national, and global realities.',
        'Pursue lifelong learning for personal and professional growth through varied experiential and field-based opportunities.',
        'Graduates of colleges are qualified for various types of employment and participate in development activities and public discourses, particularly in response to the needs of the communities they serve.',
        'Demonstrate in-depth understanding of the diversity of learners in various learning areas.',
    ];

    $programs = [
        [
            'name' => 'BACHELOR IN ELEMENTARY EDUCATION',
            'numbered' => false, // the supplied lists carry no numbers
            'peoIntro' => 'Three to five years after graduation, the BS in Elementary Education alumni shall:',
            'peos' => $peos,
            'piloIntro' => 'At the completion of the BS in Elementary Education program, the students are expected to:',
            'pilos' => $pilos,
        ],
        [
            'name' => 'BACHELOR IN SECONDARY EDUCATION',
            'majors' => ['Major in English', 'Major in Mathematics', 'Major in Filipino'],
            'numbered' => false,
            'peoIntro' => 'Three to five years after graduation, the BSED alumni shall:',
            'peos' => $peos,
            'piloIntro' => 'At the completion of the BSED program, the students are expected to:',
            'pilos' => $pilos,
        ],
    ];
@endphp

@section('content')
    {{-- No seal in the banner until the college has its own logo. --}}
    <x-academics.department title="COLLEGE OF EDUCATION"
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

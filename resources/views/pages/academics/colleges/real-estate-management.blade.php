@extends('layouts.app')

@section('title', 'College of Real Estate Management - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it.
    $vision = 'To be the leading real estate management education in the Philippines through quality education and development.';

    $mission = 'Enhancement and development of professional quality education in Real Estate Management through effective teaching methodologies and professional development.';

    $contacts = [
        ['name' => 'DR. EDUARDO G. ONG', 'role' => 'Dean, Real Estate Management', 'email' => 'bsrem@lyceumalabang.edu.ph'],
        ['name' => 'MS. ANN V. VILLAREAL', 'role' => 'Program Chair, BSREM', 'email' => 'bsrem@lyceumalabang.edu.ph'],
    ];

    $socials = [
        'Lyceum of Alabang BS Real Estate Management',
    ];

    $programs = [
        [
            'name' => 'BACHELOR OF SCIENCE IN REAL ESTATE MANAGEMENT',
            'numbered' => false, // the supplied lists carry no numbers
            'peoIntro' => 'Three to five years after graduation, the BS in Real Estate Management alumni shall:',
            'peos' => [
                'have career progression in their field of specialization;',
                'demonstrate globally competitive skills and Lycean values; and',
                'engage in community and/or national development.',
            ],
            'piloIntro' => 'At the completion of the BS in Real Estate Management program, the students are expected to:',
            'pilos' => [
                'Offer or render professional advice and judgment on: (i) the acquisition, enhancement, preservation, utilization or disposition of land or improvements thereon; and (ii) the conception, planning, management and development of real estate projects. “',
                'Perform or render or offer to perform services in estimating and arriving at an opinion of or act as an expert on real estate values, such services of which shall be finally rendered by the preparation of the report in acceptable written form.',
                'Act as an agent of a party in a real estate transaction to offer, advertise, solicit, list, promote, mediate, negotiate or effect the meeting of the minds on the sale, purchase, exchange, mortgage, lease or joint venture, or other similar transactions on real estate or any interest therein.',
                'Perform service for, and on behalf of a real estate broker who is registered and licensed for or in expectation of a share in the commission, professional fee, compensation or other valuable considerations.',
                'Conduct feasibility studies and other business research/plans related to real estate.',
                'Explain the concepts, approaches, and techniques of environmental conservation as applied to the real estate industry.',
                'Know and understand the country’s national development thrusts, concerns, socio-economic and real estate indicators.',
                'Preserve and promote “Filipino historical and cultural heritage” (based on RA 7722)',
            ],
        ],
    ];
@endphp

@section('content')
    {{-- No seal in the banner until the college has its own logo. --}}
    <x-academics.department title="COLLEGE OF REAL ESTATE MANAGEMENT"
        :sections="['vision' => 'VISION', 'mission' => 'MISSION', 'contact' => 'CONTACT DETAILS', 'social' => 'SOCIAL MEDIA PAGE', 'programs' => 'PROGRAMS']">

        <x-academics.section id="vision" title="VISION" icon="vision">
            <x-academics.statement :text="$vision" />
        </x-academics.section>

        <x-academics.section id="mission" title="MISSION" icon="mission">
            <x-academics.statement :text="$mission" />
        </x-academics.section>

        <x-academics.section id="contact" title="CONTACT DETAILS" icon="contact">
            <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc 143" />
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

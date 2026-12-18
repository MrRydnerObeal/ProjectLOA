@extends('layouts.about', ['module' => 'Admissions', 'pageTitle' => 'Scholarships and Grants'])

{{-- Official wording, copied exactly from the school's website: do not edit it. --}}
@php
    $shsAlumniRates = [
        '100 % with Highest Honors',
        '50% with High Honors',
        '40% with Honors',
        '25% SHS Alumni',
    ];

    $academicGuidelines = [
        'Applicant must be a bonafide, regular student taking regular load prescribed in the curriculum.',
        'Any applicant whether graduating or not, maybe a candidate for honors. They must not have grades lower than 1.75 or its numerical equivalent of 90 in all academic subjects in any term and in any year level.',
        'Applicant must have grades not lower than 2.25 or its equivalent numeric of 84 in PE & NSTP. Note: PE & NSTP grades obtained shall not be included in the computation of General Weighted Average (GWA)',
        'Applicants for honors at any level must have done the entire work of the grade/year level in this institution. Thus, students who transfer during the school be eligible for honors.',
        'To qualify for the tuition fee discount scheme program set by this institution set by this institution the following standards must be complied with.',
    ];

    $gwaScheme = [
        'GWA of 1.50 (93-95) 25% Note: Regular load prescribed',
        'GWA of 1.25 (96-98) 50% in the curriculum',
        'GWA of 1.00 (99-100) 100%',
    ];

    $academicFiling = [
        'Filing of application to the Office of the Registrar upon evaluation of the Academics, Registrar’s Office and approval of the President.',
        'Decision of the ACADEMIC Tribunal (OSA, OAA, OP) is final upon the authenticity of grades from the Registrar’s Office.',
    ];

    $otherLists = [
        'OTHER SCHOLARSHIP' => [
            'JUNIOR HIGH SCHOOL ALUMNI SCHOLARSHIP',
            'LOA EMPLOYEE’S FAMILY SCHOLARSHIP',
            'DR. DANILO V. AYAP SCHOLARSHIP',
        ],
        'ORGANIZATION SCHOLARHIP' => [
            'SUPREME STUDENT COUNCIL',
            'NSTP-ROTC',
            'THE LYCEAN TIMES',
            'SPORTS AND CULTURAL SCHOLARSHIP',
        ],
        'DISCOUNTS' => [
            'SIBLINGS DISCOUNT',
            'PERSON WITH DISABILITY',
        ],
    ];

    $cardIcon = 'M4.26 10.15A50.6 50.6 0 0 0 2.66 15.4 60.4 60.4 0 0 1 12 20.9a60.4 60.4 0 0 1 9.34-5.5 50.6 50.6 0 0 0-1.6-5.25m-15.48 0a49.03 49.03 0 0 0-1.94-.94A59.9 59.9 0 0 1 12 3.49a59.9 59.9 0 0 1 10.4 5.72c-.66.31-1.3.62-1.94.94m-15.48 0A50.7 50.7 0 0 1 12 13.49a50.7 50.7 0 0 1 7.74-3.34M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.68A55.4 55.4 0 0 1 12 8.44m-7.01 10.29a5.97 5.97 0 0 0 1.76-4.24v-1.5';

    $card = 'rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8';
    $heading = 'flex items-center gap-3 text-xl font-bold text-indigo-950';
    $badge = 'flex size-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700';
    $body = 'mt-4 leading-relaxed text-slate-700';
@endphp

@section('about-content')
    <div class="space-y-6">
        <p class="rounded-2xl border-l-4 border-amber-400 bg-amber-50 px-5 py-4 leading-relaxed text-slate-800">Lyceum of Alabang offers scholarships and financial assistance programs to support deserving and qualified students. These opportunities aim to promote academic excellence, recognize talent, and provide access to quality education for those in need.</p>

        {{-- SHS Alumni Privilege --}}
        <article class="{{ $card }}">
            <h2 class="{{ $heading }}">
                <span class="{{ $badge }}"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $cardIcon }}" /></svg></span>
                SHS ALUMNI PRIVILEGE
            </h2>
            <p class="{{ $body }}">Lyceum of Alabang offers scholarship opportunities to recognize and reward the academic achievements and loyalty of its Senior High School alumni. These programs aim to promote excellence, provide financial assistance, and encourage a culture of responsibility and success among students. The scholarship is valid for four (4) years of continuous college education within the institution.</p>
            <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach ($shsAlumniRates as $rate)
                    <li class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-medium text-indigo-950">
                        <span aria-hidden="true" class="size-2.5 shrink-0 rounded-full bg-amber-400 ring-4 ring-amber-100"></span>
                        {{ $rate }}
                    </li>
                @endforeach
            </ul>
        </article>

        {{-- BTVTEd Scholarship --}}
        <article class="{{ $card }}">
            <h2 class="{{ $heading }}">
                <span class="{{ $badge }}"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $cardIcon }}" /></svg></span>
                BACHELOR OF TECHNICAL-VOCATIONAL TEACHER EDUCATION SCHOLARSHIP
            </h2>
            <p class="{{ $body }}">This scholarship provides financial support to students enrolled in the Bachelor of Technical-Vocational Teacher Education (BTVTEd) program. It is designed to promote academic excellence while supporting the institution’s mission of delivering quality education and technical-vocational training. Qualified students will receive a 50% discount on tuition and miscellaneous fees valid for four (4) years of continuous college education within the institution.</p>
        </article>

        {{-- Academic Scholarship --}}
        <article class="{{ $card }}">
            <h2 class="{{ $heading }}">
                <span class="{{ $badge }}"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $cardIcon }}" /></svg></span>
                ACADEMIC SCHOLARSHIP
            </h2>
            <p class="{{ $body }}">Under Article 15 & 16 of 2000 Revised Expanded Edition of the Education Law and the Private Schools and by virtue of Students Manual Revised Edition SY 2010-2011; the following guidelines in conferment by the Office of the President, Academic Affairs Office of Student Affairs and Registrar’s Office shall be implemented to date June 11, 2012.</p>

            <x-nested-list :items="$academicGuidelines" class="mt-4" />

            <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-5">
                <p class="font-semibold text-indigo-950">GWA Earned Discount Scheme Total No. of Units Enrolled</p>
                <x-nested-list :items="$gwaScheme" class="mt-3" />
            </div>

            <p class="mt-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-relaxed text-amber-950">Note: In case the number of units enrolled is below 23 units, please be vigilant of the requirement mentioned in the letter A requirement guideline. Other fees such as miscellaneous and laboratory fees are not included in this program.</p>

            <x-nested-list :items="$academicFiling" class="mt-5" />
        </article>

        {{-- Other scholarships, organization scholarships and discounts --}}
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($otherLists as $title => $items)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="border-b-2 border-amber-400 pb-2 font-bold text-indigo-950">{{ $title }}</h2>
                    <x-nested-list :items="$items" class="mt-4 text-sm" />
                </article>
            @endforeach
        </div>
    </div>
@endsection

@extends('layouts.about', ['module' => 'Admissions', 'pageTitle' => 'Requirements and Procedure'])

@php
    // Official wording, copied exactly from the school's website: do not edit it.
    $requirements = [
        'Freshmen:' => [
            'Photocopy of latest PSA birth certificate',
            'Original copy of Form 138 (Report Card)',
            'Original Certificate of Good Moral Character',
            'Long brown and plastic envelope (2 pcs.)',
            '2x2 picture (4 pcs. – white/blue background)',
        ],
        'Transferees:' => [
            'Certificate of Honorable Dismissal',
            'Copy of Grades with subject description for pre-evaluation',
            'Original Certificate of Good Moral Character',
            'Long brown and plastic envelope (2 pcs.)',
            '2x2 picture (4 pcs. – white/blue background)',
        ],
        'For Post Graduate Program:' => [
            'Transcript of Record (Original)',
            'Passport size picture (4 pcs. – white/blue background)',
            'Long brown and plastic envelope (2 pcs.)',
        ],
        'Foreign Students:' => [
            'Student VISA or Special Study Permit issued by the Bureau of Immigration',
            'Photocopy of passport',
            'Birth Certificate',
            'Long brown and plastic envelope (2 pcs.)',
            '2x2 picture (4 pcs. – white/blue background)',
        ],
    ];

    $steps = [
        ['label' => 'STEP 1: ADMISSION OFFICE.', 'text' => 'CAPS and initial checking of requirements.'],
        ['label' => "STEP 2: DEAN'S OFFICE.", 'text' => 'Interview, Evaluation of Grades, and Advising of Subjects to enroll.'],
        ['label' => "STEP 3: REGISTRAR'S OFFICE.", 'text' => 'Submission of Pertinent Documents and Enlistment.'],
        ['label' => 'STEP 4: ASSESSMENT (ITM OFFICE).', 'text' => 'Assessment of Fees and Discounts.'],
        ['label' => 'STEP 5: CASHIER.', 'text' => 'Payment of Tuition Fees.'],
        ['label' => "STEP 6: REGISTRAR'S OFFICE.", 'text' => 'Printing of Certificate of Registration (COR).'],
    ];

    $otherServices = [
        'Releasing of MS Team Account',
        'Processing/Releasing of ID',
        'Medical/Dental Services',
        'VCAT Assistance',
    ];

    // Icon paths (24x24, stroke) for the section cards.
    $icons = [
        'requirements' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.11c0-1.13-.84-2.08-1.96-2.17a48.4 48.4 0 0 0-1.12-.08m-5.8 0a2.25 2.25 0 0 0-.08.6c0 .41.34.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.08-.6m-5.84 0A2.25 2.25 0 0 1 13.5 2.25H15a2.25 2.25 0 0 1 2.17 1.61M8.25 8.25H4.88c-.62 0-1.13.5-1.13 1.13v10.5c0 .62.5 1.12 1.13 1.12h9.75c.62 0 1.12-.5 1.12-1.12V9.38c0-.62-.5-1.13-1.12-1.13H8.25ZM6.75 12h.01v.01h-.01V12Zm0 3h.01v.01h-.01V15Zm0 3h.01v.01h-.01V18Z',
        'procedure' => 'M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.01v.01h-.01v-.01Zm.38 0a.38.38 0 1 1-.75 0 .38.38 0 0 1 .75 0ZM3.75 12h.01v.01h-.01V12Zm.38 0a.38.38 0 1 1-.75 0 .38.38 0 0 1 .75 0Zm-.38 5.25h.01v.01h-.01v-.01Zm.38 0a.38.38 0 1 1-.75 0 .38.38 0 0 1 .75 0Z',
    ];
@endphp

@section('about-content')
    <div class="space-y-6">
        {{-- Admission Requirements --}}
        <article id="admission-requirements" class="scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="flex items-center gap-3 text-xl font-bold text-indigo-950">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons['requirements'] }}" /></svg>
                </span>
                Admission Requirements
            </h2>
            <hr class="mt-5 border-t-2 border-amber-400">

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($requirements as $group => $items)
                    <section class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <h3 class="font-semibold text-indigo-950">{{ $group }}</h3>
                        <ol class="mt-3 list-decimal space-y-1.5 pl-5 text-slate-700 marker:font-semibold marker:text-amber-600">
                            @foreach ($items as $item)
                                <li class="pl-1 leading-relaxed">{{ $item }}</li>
                            @endforeach
                        </ol>
                    </section>
                @endforeach
            </div>
        </article>

        {{-- Admission Procedure. /admissions/procedures redirects to this anchor. --}}
        <article id="admission-procedure" class="scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="flex items-center gap-3 text-xl font-bold text-indigo-950">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons['procedure'] }}" /></svg>
                </span>
                Admission Procedure
            </h2>
            <hr class="mt-5 border-t-2 border-amber-400">

            <h3 class="mt-6 font-semibold text-indigo-950">Freshmen / Transferees:</h3>
            <ol class="mt-4 space-y-3">
                @foreach ($steps as $step)
                    <li class="flex gap-4 rounded-xl border border-l-4 border-slate-200 border-l-amber-400 bg-white p-4 shadow-sm">
                        <span aria-hidden="true" class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-sm font-bold text-amber-300">{{ $loop->iteration }}</span>
                        <p class="self-center leading-relaxed text-slate-700">
                            <strong class="font-semibold text-indigo-950">{{ $step['label'] }}</strong>
                            {{ $step['text'] }}
                        </p>
                    </li>
                @endforeach
            </ol>

            <hr class="mt-8 border-slate-200">

            <h3 class="mt-6 font-semibold text-indigo-950">Other Services</h3>
            <x-nested-list :items="$otherServices" class="mt-3" />
        </article>
    </div>
@endsection

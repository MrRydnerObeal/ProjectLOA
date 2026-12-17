@extends('layouts.admin')

@section('title', 'Admissions')
@section('heading', 'Admissions Content')

{{-- Front-end only. TODO backend: AdmissionCmsController manages requirements, steps, Scholarship and AdmissionResult records. --}}
@section('content')
    <form method="POST" action="#" class="space-y-6">
        @csrf
        <x-admin.panel title="Requirements and Procedures">
            <div class="grid gap-5 md:grid-cols-2">
                <x-field label="Requirements for new students" name="req_new" type="textarea" rows="5" hint="One per line." />
                <x-field label="Requirements for transferees" name="req_transferee" type="textarea" rows="5" hint="One per line." />
                <div class="md:col-span-2">
                    <x-field label="Enrollment steps" name="procedures" type="textarea" rows="5" hint="One step per line." />
                </div>
            </div>
            <div class="mt-5 flex justify-end">
                <x-admin.button type="submit">Save changes</x-admin.button>
            </div>
        </x-admin.panel>
    </form>

    <x-admin.panel title="Scholarships" flush>
        <x-slot:actions>
            <x-admin.button>Add scholarship</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Scholarship', 'Benefit', 'For']" :rows="[
            ['Academic Scholarship', 'Discount on tuition', 'Students with high grades'],
            ['Sibling Discount', 'Discount on tuition', 'Families with two or more enrolled children'],
        ]" />
    </x-admin.panel>

    <x-admin.panel title="Entrance Exam Results" flush>
        <x-slot:actions>
            <x-admin.button variant="secondary">Upload results (CSV)</x-admin.button>
            <x-admin.button>Add result</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Reference no.', 'Applicant', 'Level applied', 'Result']" :rows="[
            ['APP-0001', 'Applicant Name', 'College', 'Passed'],
            ['APP-0002', 'Applicant Name', 'Senior High School', 'Pending'],
        ]" />
    </x-admin.panel>
@endsection

@extends('layouts.admin')

@section('title', 'Academics')
@section('heading', 'Academics Content')

{{-- Front-end only. TODO backend: AcademicCmsController manages Department and Program records. --}}
@section('content')
    <x-admin.panel title="Programs" flush>
        <x-slot:actions>
            <x-admin.button>Add program</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Program', 'Level', 'Department', 'Status']" :rows="[
            ['Program name', 'College', 'Department', 'Published'],
            ['Strand name', 'Senior High School', 'Department', 'Published'],
            ['Course name', 'Tech-Voc', 'Department', 'Draft'],
        ]" />
    </x-admin.panel>

    <x-admin.panel title="Departments" flush>
        <x-slot:actions>
            <x-admin.button>Add department</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Department', 'Head', 'Programs']" :rows="[
            ['Department name', 'Name of department head', '3'],
            ['Department name', 'Name of department head', '2'],
        ]" />
    </x-admin.panel>

    <x-admin.panel title="Add / edit a program">
        <form method="POST" action="#" class="grid gap-5 md:grid-cols-2">
            @csrf
            <x-field label="Program name" name="name" required />
            <x-field label="Level" name="level" type="select">
                <option>Basic Education</option>
                <option>Senior High School</option>
                <option>Tech-Voc</option>
                <option>College</option>
            </x-field>
            <x-field label="Department" name="department_id" type="select">
                <option>Department name</option>
            </x-field>
            <x-field label="Duration" name="duration" placeholder="e.g. 4 years" />
            <div class="md:col-span-2">
                <x-field label="Overview" name="overview" type="textarea" rows="4" />
            </div>
            <div class="md:col-span-2">
                <x-field label="Career opportunities" name="careers" type="textarea" rows="3" hint="One per line." />
            </div>
            <div class="flex justify-end gap-3 md:col-span-2">
                <x-admin.button variant="secondary">Save as draft</x-admin.button>
                <x-admin.button type="submit">Publish</x-admin.button>
            </div>
        </form>
    </x-admin.panel>
@endsection

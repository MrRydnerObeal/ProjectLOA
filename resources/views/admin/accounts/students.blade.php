@extends('layouts.admin')

@section('title', 'Student Accounts')
@section('heading', 'Student Accounts')

@section('content')
    @include('admin.accounts._toolbar', ['placeholder' => 'Search by name or student no.', 'filters' => ['All levels', 'Basic Education', 'Senior High', 'Tech-Voc', 'College']])

    {{-- Sample rows. TODO backend: AccountController passes $students (User with role student). --}}
    <x-admin.panel title="Students" flush>
        <x-slot:actions>
            <x-admin.button variant="secondary">Import CSV</x-admin.button>
            <x-admin.button>Add student</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Student no.', 'Name', 'Level / Program', 'Email', 'Status']" :rows="[
            ['2027-00001', 'Student Name', 'College - Program', 'student@example.com', 'Active'],
            ['2027-00002', 'Student Name', 'Senior High - Strand', 'student@example.com', 'Active'],
            ['2027-00003', 'Student Name', 'Grade 7', 'student@example.com', 'Inactive'],
        ]" />
    </x-admin.panel>
@endsection

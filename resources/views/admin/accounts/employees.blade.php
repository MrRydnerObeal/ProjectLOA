@extends('layouts.admin')

@section('title', 'Employee Accounts')
@section('heading', 'Employee Accounts')

@section('content')
    @include('admin.accounts._toolbar', ['placeholder' => 'Search by name or employee no.', 'filters' => ['All departments', 'Faculty', 'Staff', 'Administration']])

    {{-- Sample rows. TODO backend: AccountController passes $employees (User with role employee). --}}
    <x-admin.panel title="Employees" flush>
        <x-slot:actions>
            <x-admin.button>Add employee</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Employee no.', 'Name', 'Position', 'Department', 'Role']" :rows="[
            ['EMP-0001', 'Employee Name', 'Instructor', 'Department', 'Employee'],
            ['EMP-0002', 'Employee Name', 'Registrar', 'Administration', 'Admin'],
            ['EMP-0003', 'Employee Name', 'Staff', 'Department', 'Employee'],
        ]" />
    </x-admin.panel>
@endsection

@extends('layouts.app')

@section('title', 'Employee Portal - Lyceum of Alabang')

@php
    // Sample data. TODO backend: load from the logged-in employee (auth()->user()).
    $employee = ['name' => 'Employee Name', 'id' => 'EMP-0000', 'position' => 'Position', 'department' => 'Department'];
    $stats = ['Classes handled' => '5', 'Students' => '180', 'Leave credits' => '10'];
    $classes = [
        ['code' => 'SUBJ 101', 'section' => 'Section A', 'schedule' => 'MWF 8:00 - 9:00 AM', 'students' => 40],
        ['code' => 'SUBJ 101', 'section' => 'Section B', 'schedule' => 'MWF 9:00 - 10:00 AM', 'students' => 38],
        ['code' => 'SUBJ 205', 'section' => 'Section A', 'schedule' => 'TTh 1:00 - 2:30 PM', 'students' => 35],
    ];
@endphp

@section('content')
    <x-page-header module="Portal" title="Employee Portal" :intro="'Welcome back, ' . $employee['name'] . '.'" />
    @include('portal._nav', ['portal' => 'employee'])

    <section class="mx-auto max-w-6xl space-y-8 px-4 py-10">
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Employee no.</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $employee['id'] }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $employee['position'] }} &middot; {{ $employee['department'] }}</p>
            </div>
            @foreach ($stats as $label => $value)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="mt-1 text-2xl font-bold text-indigo-950">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <h2 class="border-b border-slate-200 px-6 py-4 font-semibold text-slate-900">My Classes</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            @foreach (['Subject', 'Section', 'Schedule', 'Students'] as $heading)
                                <th scope="col" class="px-6 py-3 font-semibold">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($classes as $class)
                            <tr>
                                <td class="px-6 py-3 font-medium text-slate-900">{{ $class['code'] }}</td>
                                <td class="px-6 py-3">{{ $class['section'] }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ $class['schedule'] }}</td>
                                <td class="px-6 py-3">{{ $class['students'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-900">Memos for employees</h2>
            <p class="mt-2 text-sm text-slate-600">No new memos.</p>
        </div>
    </section>
@endsection

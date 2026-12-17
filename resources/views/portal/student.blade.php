@extends('layouts.app')

@section('title', 'Student Portal - Lyceum of Alabang')

@php
    // Sample data. TODO backend: load from the logged-in student (auth()->user()).
    $student = ['name' => 'Student Name', 'id' => '2027-00000', 'program' => 'Program / Grade level', 'year' => 'Year level'];
    $stats = ['Units enrolled' => '21', 'General average' => '--', 'Balance' => '₱ 0.00'];
    $subjects = [
        ['code' => 'SUBJ 101', 'title' => 'Subject title', 'schedule' => 'MWF 8:00 - 9:00 AM', 'room' => 'Room', 'grade' => '--'],
        ['code' => 'SUBJ 102', 'title' => 'Subject title', 'schedule' => 'TTh 9:00 - 10:30 AM', 'room' => 'Room', 'grade' => '--'],
        ['code' => 'SUBJ 103', 'title' => 'Subject title', 'schedule' => 'MWF 10:00 - 11:00 AM', 'room' => 'Room', 'grade' => '--'],
        ['code' => 'SUBJ 104', 'title' => 'Subject title', 'schedule' => 'TTh 1:00 - 2:30 PM', 'room' => 'Room', 'grade' => '--'],
    ];
@endphp

@section('content')
    <x-page-header module="Portal" title="Student Portal" :intro="'Welcome back, ' . $student['name'] . '.'" />
    @include('portal._nav', ['portal' => 'student'])

    <section class="mx-auto max-w-6xl space-y-8 px-4 py-10">
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Student no.</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $student['id'] }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $student['program'] }} &middot; {{ $student['year'] }}</p>
            </div>
            @foreach ($stats as $label => $value)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="mt-1 text-2xl font-bold text-indigo-950">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <h2 class="border-b border-slate-200 px-6 py-4 font-semibold text-slate-900">Class Schedule &amp; Grades</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            @foreach (['Code', 'Subject', 'Schedule', 'Room', 'Grade'] as $heading)
                                <th scope="col" class="px-6 py-3 font-semibold">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($subjects as $subject)
                            <tr>
                                <td class="px-6 py-3 font-medium text-slate-900">{{ $subject['code'] }}</td>
                                <td class="px-6 py-3">{{ $subject['title'] }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ $subject['schedule'] }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ $subject['room'] }}</td>
                                <td class="px-6 py-3 font-semibold">{{ $subject['grade'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-900">Announcements for students</h2>
            <p class="mt-2 text-sm text-slate-600">No new announcements.</p>
        </div>
    </section>
@endsection

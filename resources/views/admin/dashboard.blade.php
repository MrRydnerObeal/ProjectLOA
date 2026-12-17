@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@php
    // Sample numbers. TODO backend: DashboardController passes real counts.
    $stats = ['Students' => '0', 'Employees' => '0', 'News posts' => '0', 'Upcoming events' => '0'];
    $shortcuts = [
        'admin.cms.news-events' => 'Post news or an event',
        'admin.cms.homepage' => 'Edit the homepage',
        'admin.cms.media' => 'Upload photos',
        'admin.accounts.students' => 'Add a student account',
    ];
@endphp

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $label => $value)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-3xl font-bold text-indigo-950">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_20rem]">
        <x-admin.panel title="Recent changes" flush>
            <x-admin.table :actions="false" :headings="['What', 'Section', 'By', 'When']" :rows="[
                ['Sample: updated hero banner', 'Homepage', 'Admin', 'Today'],
                ['Sample: posted a news story', 'News & Events', 'Admin', 'Yesterday'],
            ]" />
        </x-admin.panel>

        <x-admin.panel title="Quick actions">
            <ul class="space-y-2">
                @foreach ($shortcuts as $name => $text)
                    <li><a href="{{ route($name) }}" class="block rounded-md border border-slate-200 px-4 py-3 text-sm font-medium text-slate-800 hover:border-indigo-300 hover:bg-indigo-50">{{ $text }}</a></li>
                @endforeach
            </ul>
        </x-admin.panel>
    </div>
@endsection

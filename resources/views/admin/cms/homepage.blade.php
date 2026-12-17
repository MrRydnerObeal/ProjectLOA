@extends('layouts.admin')

@section('title', 'Homepage')
@section('heading', 'Homepage Content')

{{-- Front-end only. TODO backend: HomepageCmsController@update saves these and PageController@home reads them. --}}
@section('content')
    <form method="POST" action="#" class="space-y-6">
        @csrf

        <x-admin.panel title="Hero Banner">
            <div class="grid gap-5 md:grid-cols-2">
                <x-field label="Small text above the title" name="hero_eyebrow" value="Welcome to" />
                <x-field label="Title" name="hero_title" value="Lyceum of Alabang" />
                <div class="md:col-span-2">
                    <x-field label="Welcome message" name="hero_text" type="textarea" rows="3" value="Write a short welcome message or the school tagline here." />
                </div>
                <x-field label="Background image" name="hero_image" type="file" accept="image/*" hint="Wide photo, at least 1920 x 1080." />
            </div>
        </x-admin.panel>

        <x-admin.panel title="Announcements" flush>
            <x-slot:actions>
                <x-admin.button>Add announcement</x-admin.button>
            </x-slot:actions>
            <x-admin.table :headings="['Title', 'Date', 'Show on homepage']" :rows="[
                ['Announcement title', 'Month 1, 2027', 'Yes'],
                ['Announcement title', 'Month 1, 2027', 'Yes'],
            ]" />
        </x-admin.panel>

        <x-admin.panel title="Featured Programs">
            <p class="text-sm text-slate-600">Pick which programs appear on the homepage.</p>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach (['Basic Education', 'Senior High School', 'Tech-Voc', 'College'] as $program)
                    <label class="flex items-center gap-3 rounded-md border border-slate-200 px-4 py-3 text-sm">
                        <input type="checkbox" name="featured[]" value="{{ $program }}" checked class="size-4 accent-indigo-900">
                        {{ $program }}
                    </label>
                @endforeach
            </div>
        </x-admin.panel>

        <div class="flex justify-end gap-3">
            <x-admin.button :href="route('home')" variant="secondary" target="_blank">Preview</x-admin.button>
            <x-admin.button type="submit">Save changes</x-admin.button>
        </div>
    </form>
@endsection

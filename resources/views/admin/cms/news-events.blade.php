@extends('layouts.admin')

@section('title', 'News & Events')
@section('heading', 'News & Events')

{{-- Front-end only. TODO backend: NewsEventCmsController manages NewsPost and Event records. --}}
@section('content')
    <x-admin.panel title="News posts" flush>
        <x-slot:actions>
            <x-admin.button>New post</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Title', 'Category', 'Date', 'Status']" :rows="[
            ['Title of a school news story', 'Campus', 'Month 1, 2027', 'Published'],
            ['Title of another news story', 'Academics', 'Month 1, 2027', 'Draft'],
        ]" />
    </x-admin.panel>

    <x-admin.panel title="Events" flush>
        <x-slot:actions>
            <x-admin.button>New event</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Event', 'Date', 'Venue', 'Status']" :rows="[
            ['Event name', 'Jan 15, 2027', 'Venue', 'Upcoming'],
            ['Event name', 'Feb 2, 2027', 'Venue', 'Upcoming'],
        ]" />
    </x-admin.panel>

    <x-admin.panel title="Write a news post">
        <form method="POST" action="#" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2">
            @csrf
            <div class="md:col-span-2">
                <x-field label="Title" name="title" required />
            </div>
            <x-field label="Category" name="category" type="select">
                <option>Campus</option>
                <option>Academics</option>
                <option>Sports</option>
                <option>Announcement</option>
            </x-field>
            <x-field label="Publish date" name="published_at" type="date" />
            <div class="md:col-span-2">
                <x-field label="Cover photo" name="image" type="file" accept="image/*" />
            </div>
            <div class="md:col-span-2">
                <x-field label="Short summary" name="excerpt" type="textarea" rows="2" />
            </div>
            <div class="md:col-span-2">
                <x-field label="Story" name="body" type="textarea" rows="8" />
            </div>
            <div class="flex justify-end gap-3 md:col-span-2">
                <x-admin.button variant="secondary">Save as draft</x-admin.button>
                <x-admin.button type="submit">Publish</x-admin.button>
            </div>
        </form>
    </x-admin.panel>
@endsection

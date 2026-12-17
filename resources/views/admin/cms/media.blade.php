@extends('layouts.admin')

@section('title', 'Media Library')
@section('heading', 'Media Library')

{{-- Front-end only. TODO backend: MediaController stores uploads (storage/app/public) and lists them here as $media. --}}
@php
    $media = $media ?? [
        ['name' => 'loa-logo.png', 'url' => asset('images/loa-logo.png')],
        ['name' => 'splash-bg.jpg', 'url' => asset('images/splash-bg.jpg')],
    ];
@endphp

@section('content')
    <x-admin.panel title="Upload">
        <form method="POST" action="#" enctype="multipart/form-data" class="flex flex-wrap items-end gap-4">
            @csrf
            <div class="min-w-64 flex-1">
                <x-field label="Choose images" name="files[]" type="file" accept="image/*" multiple hint="JPG or PNG. Keep each file under 2 MB." />
            </div>
            <x-admin.button type="submit">Upload</x-admin.button>
        </form>
    </x-admin.panel>

    <x-admin.panel title="All files">
        <ul class="grid gap-4 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ($media as $file)
                <li class="overflow-hidden rounded-lg border border-slate-200">
                    <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="aspect-square w-full bg-slate-100 object-cover">
                    <div class="flex items-center justify-between gap-2 p-3 text-xs">
                        <span class="truncate text-slate-700">{{ $file['name'] }}</span>
                        <button type="button" class="font-medium text-red-700 hover:underline">Delete</button>
                    </div>
                </li>
            @endforeach
        </ul>
    </x-admin.panel>
@endsection

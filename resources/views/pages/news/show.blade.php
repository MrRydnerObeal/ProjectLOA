@extends('layouts.app')

{{-- One news story. Reached from /news/{slug}; later NewsEventController passes the real $post. --}}
@php
    $post = $post ?? [
        'title' => (string) str($slug ?? 'news')->headline(),
        'date' => 'Month 1, 2027',
        'author' => 'Author name',
        'body' => ['Write the first paragraph of the story here.', 'Add more paragraphs as needed.'],
    ];
@endphp

@section('title', $post['title'] . ' - Lyceum of Alabang')

@section('content')
    <x-page-header module="News" :title="$post['title']" :intro="$post['date'] . ' · By ' . $post['author']" />

    <article class="mx-auto max-w-3xl px-4 py-12 sm:py-16">
        <x-photo :src="$post['image'] ?? null" :alt="$post['title']" label="Story photo" class="aspect-video w-full rounded-2xl" />
        <div class="mt-8 space-y-5 text-lg leading-relaxed text-slate-700">
            @foreach ($post['body'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
        <a href="{{ route('news.index') }}" class="mt-12 inline-block font-semibold text-indigo-800 hover:underline"><span aria-hidden="true">&larr;</span> Back to all news</a>
    </article>
@endsection

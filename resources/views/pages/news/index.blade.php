@extends('layouts.app')

@section('title', 'News - Lyceum of Alabang')

@php
    // Sample list. Later NewsEventController passes $posts (NewsPost model, paginated).
    $posts = $posts ?? collect(range(1, 7))->map(fn ($i) => [
        'slug' => 'sample-news-' . $i,
        'date' => 'Month ' . $i . ', 2027',
        'category' => $i % 2 ? 'Campus' : 'Academics',
        'title' => 'Title of a school news story ' . $i,
        'excerpt' => 'A short summary of the story appears here.',
    ])->all();
    $featured = array_shift($posts);
@endphp

@section('content')
    <x-page-header module="News & Events" title="News" intro="Stories and updates from around campus." />

    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <article class="grid overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:grid-cols-2">
            <x-photo :src="$featured['image'] ?? null" :alt="$featured['title']" label="Featured photo" class="aspect-video w-full md:aspect-auto md:h-full" />
            <div class="flex flex-col justify-center p-8">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Featured &middot; {{ $featured['category'] }}</p>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">
                    <a href="{{ route('news.show', $featured['slug']) }}" class="hover:text-indigo-900 hover:underline">{{ $featured['title'] }}</a>
                </h2>
                <p class="mt-1 text-sm text-slate-500">{{ $featured['date'] }}</p>
                <p class="mt-4 text-slate-600">{{ $featured['excerpt'] }}</p>
            </div>
        </article>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <x-photo :src="$post['image'] ?? null" :alt="$post['title']" label="News photo" class="aspect-video w-full" />
                    <div class="p-6">
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">{{ $post['category'] }}</p>
                        <h2 class="mt-1 font-semibold text-slate-900">
                            <a href="{{ route('news.show', $post['slug']) }}" class="hover:text-indigo-900 hover:underline">{{ $post['title'] }}</a>
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $post['date'] }}</p>
                        <p class="mt-2 text-sm text-slate-600">{{ $post['excerpt'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection

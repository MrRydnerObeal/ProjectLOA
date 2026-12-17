@extends('layouts.app')

@section('title', 'Home - Lyceum of Alabang')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-16">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-700">Official School Website</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                Lyceum of Alabang
            </h1>
            <p class="mt-4 max-w-2xl text-base text-slate-600">
                Laravel Blade &amp; Vite starter setup is ready. Build frontend pages in
                <code>resources/views/pages/</code> and backend logic in
                <code>app/Http/Controllers/</code>.
            </p>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'The Hymn - Lyceum of Alabang')

@section('content')
    <x-page-header module="About Us" title="The Hymn" intro="The official hymn of Lyceum of Alabang." />

    <section class="mx-auto max-w-3xl px-4 py-12 sm:py-16">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm sm:p-12">
            <p class="text-sm font-semibold uppercase tracking-wider text-amber-700">Lyceum of Alabang Hymn</p>

            {{-- TODO content: paste the hymn lyrics, one <p> per stanza, lines split with <br>. --}}
            <div class="mt-8 space-y-8 text-lg leading-loose text-slate-800">
                <p>First line of the first stanza<br>Second line<br>Third line<br>Fourth line</p>
                <p class="font-semibold text-indigo-950">Chorus line one<br>Chorus line two<br>Chorus line three<br>Chorus line four</p>
                <p>First line of the second stanza<br>Second line<br>Third line<br>Fourth line</p>
            </div>

            <p class="mt-10 text-sm text-slate-500">Words by: Name &middot; Music by: Name</p>
        </div>
    </section>
@endsection

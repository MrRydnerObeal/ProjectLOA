@extends('layouts.app')

@section('title', 'The Seal - Lyceum of Alabang')

@php
    // The four symbols on the seal. TODO content: write what each one means.
    $symbols = [
        ['name' => 'The People', 'text' => 'Explain what the group of people stands for.'],
        ['name' => 'The Torch and Book', 'text' => 'Explain what the torch and open book stand for.'],
        ['name' => 'The Buildings', 'text' => 'Explain what the buildings stand for.'],
        ['name' => 'The Gear and Lightning', 'text' => 'Explain what the gear and lightning bolt stand for.'],
        ['name' => 'The Laurel Leaves', 'text' => 'Explain what the laurel leaves stand for.'],
        ['name' => '2003', 'text' => 'The year the school was founded.'],
    ];
@endphp

@section('content')
    <x-page-header module="About Us" title="The Seal" intro="The meaning behind the Lyceum of Alabang seal." />

    <section class="mx-auto grid max-w-6xl items-start gap-12 px-4 py-12 sm:py-16 lg:grid-cols-[22rem_1fr]">
        <img src="{{ asset('images/loa-logo.png') }}" alt="The Lyceum of Alabang seal" class="mx-auto w-full max-w-sm rounded-full shadow-xl">

        <dl class="grid gap-4 sm:grid-cols-2">
            @foreach ($symbols as $symbol)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <dt class="font-semibold text-indigo-950">{{ $symbol['name'] }}</dt>
                    <dd class="mt-2 text-sm text-slate-600">{{ $symbol['text'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
@endsection

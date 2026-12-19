@extends('layouts.app')

@section('title', 'Test Results - Lyceum of Alabang')

{{-- Front-end only. TODO backend: AdmissionController looks up AdmissionResult by reference number and passes $result. --}}
@php
    $reference = request('reference');
@endphp

@section('content')
    <x-academics.hero module="Admissions" title="Test Results" intro="Check the result of your entrance exam." uppercase />

    <section class="mx-auto max-w-xl px-4 py-12 sm:py-16">
        <form method="GET" action="{{ route('admissions.test-results') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="space-y-4">
                <x-field label="Applicant reference number" name="reference" :value="$reference" required
                    hint="You can find this on your exam permit." />
                <x-field label="Last name" name="last_name" :value="request('last_name')" required />
            </div>
            <button type="submit" class="mt-6 w-full rounded-md bg-indigo-900 px-5 py-3 font-semibold text-white hover:bg-indigo-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                Check Result
            </button>
        </form>

        @if ($reference)
            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm" role="status">
                <p class="text-sm text-slate-500">Reference no. {{ $reference }}</p>
                <p class="mt-2 font-semibold text-slate-900">Results are not online yet.</p>
                <p class="mt-1 text-sm text-slate-600">Please check again soon or contact the Admissions Office.</p>
            </div>
        @endif
    </section>
@endsection

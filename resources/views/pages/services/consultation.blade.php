@extends('layouts.app')

@section('title', 'Consultation - Lyceum of Alabang')

@section('content')
    <x-page-header module="University Services" title="Consultation" intro="Send us your question and the right office will get back to you." />

    <section class="mx-auto grid max-w-6xl gap-12 px-4 py-12 sm:py-16 lg:grid-cols-[1fr_20rem]">
        {{-- Front-end only. TODO backend: add a POST route and ServiceController@storeConsultation, then set the action. --}}
        <form method="POST" action="#" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            <div class="grid gap-5 sm:grid-cols-2">
                <x-field label="Full name" name="name" required autocomplete="name" />
                <x-field label="Email" name="email" type="email" required autocomplete="email" />
                <x-field label="Contact number" name="phone" type="tel" autocomplete="tel" />
                <x-field label="I am a" name="role" type="select">
                    <option>Student</option>
                    <option>Parent / Guardian</option>
                    <option>Applicant</option>
                    <option>Other</option>
                </x-field>
                <div class="sm:col-span-2">
                    <x-field label="Office" name="office" type="select">
                        <option>Admissions</option>
                        <option>Registrar</option>
                        <option>Accounting</option>
                        <option>Guidance</option>
                        <option>Other</option>
                    </x-field>
                </div>
                <div class="sm:col-span-2">
                    <x-field label="Message" name="message" type="textarea" rows="5" required />
                </div>
            </div>
            <button type="submit" class="mt-6 rounded-md bg-indigo-900 px-6 py-3 font-semibold text-white hover:bg-indigo-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                Send Request
            </button>
        </form>

        <aside class="space-y-4">
            <div class="rounded-2xl bg-indigo-950 p-6 text-white">
                <h2 class="font-semibold">Office hours</h2>
                <p class="mt-2 text-sm text-indigo-200">Days and times the offices are open.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-900">Visit us</h2>
                <p class="mt-2 text-sm text-slate-600">School address, phone and email.</p>
            </div>
        </aside>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Login - Lyceum of Alabang')

@section('content')
    <section class="relative isolate flex min-h-[70vh] items-center justify-center overflow-hidden bg-indigo-950 px-4 py-16">
        <img src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 -z-10 size-full object-cover opacity-30">

        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl">
            <div class="text-center">
                <img src="{{ asset('images/loa-logo.png') }}" alt="" class="mx-auto size-20 rounded-full">
                <h1 class="mt-4 text-2xl font-bold text-slate-900">Log in to your portal</h1>
                <p class="mt-1 text-sm text-slate-600">For students, employees and administrators.</p>
            </div>

            {{-- Front-end only. TODO backend: AuthController handles POST /login and sends each role to its portal. --}}
            <form method="POST" action="#" class="mt-8 space-y-5">
                @csrf
                <x-field label="Student / Employee ID or email" name="login" required autocomplete="username" autofocus />
                <x-field label="Password" name="password" type="password" required autocomplete="current-password" />

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-slate-700">
                        <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 accent-indigo-900">
                        Remember me
                    </label>
                    <a href="#" class="font-medium text-indigo-800 hover:underline">Forgot password?</a>
                </div>

                <button type="submit" class="w-full rounded-md bg-indigo-900 px-5 py-3 font-semibold text-white hover:bg-indigo-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                    Log In
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-500">
                By logging in you agree to our <a href="{{ route('about.data-privacy') }}" class="underline hover:text-slate-700">Data Privacy notice</a>.
            </p>
        </div>
    </section>
@endsection

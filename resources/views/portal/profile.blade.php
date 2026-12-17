@extends('layouts.app')

@section('title', 'My Profile - Lyceum of Alabang')

@php
    // Sample data. TODO backend: fill from auth()->user() and pick the portal from the user's role.
    $user = ['name' => 'Student Name', 'email' => 'name@example.com', 'phone' => '', 'address' => ''];
    $portal = 'student';
@endphp

@section('content')
    <x-page-header module="Portal" title="My Profile" intro="Keep your contact details up to date." />
    @include('portal._nav', ['portal' => $portal])

    <section class="mx-auto grid max-w-6xl gap-8 px-4 py-10 lg:grid-cols-2">
        {{-- Front-end only. TODO backend: PUT to a profile update route. --}}
        <form method="POST" action="#" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            <h2 class="text-lg font-semibold text-slate-900">Personal information</h2>
            <div class="mt-6 flex items-center gap-4">
                <x-photo label="Photo" alt="Profile photo" class="size-20 rounded-full text-xs" />
                <x-field label="Change photo" name="photo" type="file" accept="image/*" />
            </div>
            <div class="mt-6 space-y-4">
                <x-field label="Full name" name="name" :value="$user['name']" autocomplete="name" />
                <x-field label="Email" name="email" type="email" :value="$user['email']" autocomplete="email" />
                <x-field label="Contact number" name="phone" type="tel" :value="$user['phone']" autocomplete="tel" />
                <x-field label="Address" name="address" type="textarea" rows="3" :value="$user['address']" autocomplete="street-address" />
            </div>
            <button type="submit" class="mt-6 rounded-md bg-indigo-900 px-5 py-2.5 font-semibold text-white hover:bg-indigo-800">Save changes</button>
        </form>

        <form method="POST" action="#" class="self-start rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            <h2 class="text-lg font-semibold text-slate-900">Change password</h2>
            <div class="mt-6 space-y-4">
                <x-field label="Current password" name="current_password" type="password" autocomplete="current-password" />
                <x-field label="New password" name="password" type="password" autocomplete="new-password" hint="At least 8 characters." />
                <x-field label="Confirm new password" name="password_confirmation" type="password" autocomplete="new-password" />
            </div>
            <button type="submit" class="mt-6 rounded-md bg-indigo-900 px-5 py-2.5 font-semibold text-white hover:bg-indigo-800">Update password</button>
        </form>
    </section>
@endsection

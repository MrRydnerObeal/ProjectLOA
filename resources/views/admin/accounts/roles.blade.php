@extends('layouts.admin')

@section('title', 'Roles & Permissions')
@section('heading', 'Roles & Permissions')

@php
    // TODO backend: store roles on the User model (student / employee / admin) and check them in middleware.
    $roles = ['Student', 'Employee', 'Admin'];
    $permissions = [
        'View own portal' => [true, true, true],
        'Edit own profile' => [true, true, true],
        'View class lists' => [false, true, true],
        'Edit website content (CMS)' => [false, false, true],
        'Manage accounts' => [false, false, true],
    ];
@endphp

@section('content')
    <x-admin.panel title="What each role can do" flush>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left font-semibold">Permission</th>
                        @foreach ($roles as $role)
                            <th scope="col" class="px-6 py-3 text-center font-semibold">{{ $role }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($permissions as $permission => $allowed)
                        <tr>
                            <th scope="row" class="px-6 py-3 text-left font-medium text-slate-900">{{ $permission }}</th>
                            @foreach ($allowed as $i => $on)
                                <td class="px-6 py-3 text-center">
                                    <input type="checkbox" @checked($on) aria-label="{{ $roles[$i] }}: {{ $permission }}" class="size-4 accent-indigo-900">
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-6 py-4 text-right">
            <x-admin.button>Save permissions</x-admin.button>
        </div>
    </x-admin.panel>
@endsection

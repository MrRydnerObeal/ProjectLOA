{{-- Labelled form field. type can be text, email, password, date, file, textarea or select (put <option>s in the slot).
     <x-field label="Email" name="email" type="email" required /> --}}
@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null])

@php
    $control = 'mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-600 focus:outline-2 focus:outline-indigo-600/30';
@endphp

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700">{{ $label }}</label>

    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => $control, 'rows' => 4]) }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => $control]) }}>{{ $slot }}</select>
    @elseif ($type === 'file')
        <input id="{{ $name }}" name="{{ $name }}" type="file" {{ $attributes->merge(['class' => 'mt-1 block w-full text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:font-semibold file:text-indigo-900 hover:file:bg-indigo-100']) }}>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" {{ $attributes->merge(['class' => $control]) }}>
    @endif

    @if ($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>

@props(['label'])

{{-- Replace this placeholder with the image for {{ $label }}. --}}
<div data-placeholder="{{ \Illuminate\Support\Str::slug($label) }}"
    class="program-logo-box program-logo-placeholder px-4 text-center text-sm font-semibold text-indigo-900">
    <span>
        {{ $label }}
        <span class="mt-1 block text-xs font-normal text-slate-500">Logo coming soon</span>
    </span>
</div>

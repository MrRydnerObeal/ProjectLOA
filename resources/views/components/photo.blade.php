{{-- Shows the image if src is given, otherwise a grey box. Size it with class: <x-photo :src="$url" alt="..." class="aspect-video w-full" /> --}}
@props(['src' => null, 'alt' => '', 'label' => 'Photo'])

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div role="img" aria-label="{{ $alt ?: $label }}"
        {{ $attributes->merge(['class' => 'flex items-center justify-center bg-slate-200 text-sm font-medium text-slate-500']) }}>
        {{ $label }}
    </div>
@endif

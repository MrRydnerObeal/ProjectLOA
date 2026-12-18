{{--
    Bulleted list that can nest to any depth.
        <x-nested-list :items="[
            'Plain item',
            ['label' => 'Item with sub-items', 'children' => ['Sub-item', 'Sub-item']],
            ['label' => 'Bold group label:', 'strong' => true, 'children' => [...]],
        ]" />
    Each depth gets its own bullet style so the levels stay easy to tell apart.
--}}
@props(['items', 'depth' => 0])

@php
    $markers = ['list-disc marker:text-amber-500', 'list-[circle] marker:text-indigo-400', 'list-[square] marker:text-slate-400'];
    $marker = $markers[min($depth, count($markers) - 1)];
@endphp

<ul {{ $attributes->merge(['class' => "$marker space-y-1.5 pl-5 " . ($depth ? 'mt-1.5' : '')]) }}>
    @foreach ($items as $item)
        @php
            $label = is_array($item) ? $item['label'] : $item;
            $children = is_array($item) ? ($item['children'] ?? []) : [];
            $strong = is_array($item) && ($item['strong'] ?? false);
        @endphp
        <li class="pl-1 leading-relaxed {{ $strong ? 'font-semibold text-indigo-950' : 'text-slate-700' }}">
            {{ $label }}
            @if ($children)
                <x-nested-list :items="$children" :depth="$depth + 1" class="font-normal" />
            @endif
        </li>
    @endforeach
</ul>

{{-- Vision / Mission text. Pass a string (one paragraph) or an array (one bullet per line). Text is printed exactly as given. --}}
@props(['text'])

@if (is_array($text))
    <ul class="max-w-3xl space-y-5">
        @foreach ($text as $line)
            <li class="flex gap-4 text-lg leading-relaxed text-slate-800">
                <span class="mt-[0.7em] h-[3px] w-4 shrink-0 bg-amber-400" aria-hidden="true"></span>
                <span>{{ $line }}</span>
            </li>
        @endforeach
    </ul>
@else
    <p class="max-w-3xl border-l-[3px] border-amber-400 pl-6 font-display text-[1.45rem] leading-[1.45] text-indigo-950 sm:pl-8 sm:text-[1.7rem]">{{ $text }}</p>
@endif

{{--
    Contact directory for an Academics page.
    contacts - [['name' => ..., 'role' => ..., 'email' => optional], ...]
    tel      - the telephone text that follows "TEL NO: ", exactly as given
--}}
@props(['contacts', 'tel'])

<ul class="grid gap-x-8 gap-y-8 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($contacts as $contact)
        <li class="border-t-2 border-amber-400 pt-4">
            <p class="text-[0.95rem] leading-snug font-semibold tracking-wide text-indigo-950">{{ $contact['name'] }}</p>
            <p class="mt-1 text-sm text-slate-600">{{ $contact['role'] }}</p>
            @isset($contact['email'])
                {{-- The email text is printed exactly as given; each address inside it becomes its own mailto link. --}}
                @php
                    $linkClass = 'font-medium text-indigo-800 underline decoration-indigo-200 underline-offset-4 transition-colors hover:text-indigo-950 hover:decoration-amber-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
                    $emailHtml = collect(preg_split('/([^\s\/,;]+@[^\s\/,;]+)/', $contact['email'], -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY))
                        ->map(fn ($piece) => str_contains($piece, '@')
                            // <wbr> after "@" lets a long address wrap before the domain instead of mid-word (adds no text).
                            ? '<a href="mailto:' . e($piece) . '" class="' . $linkClass . '">' . str_replace('@', '@<wbr>', e($piece)) . '</a>'
                            : e($piece))
                        ->implode('');
                @endphp
                <p class="mt-3 flex max-w-full items-start gap-2 text-sm text-slate-600">
                    <x-academics.icon name="mail" class="mt-0.5 size-4 shrink-0 text-indigo-800" />
                    <span class="[overflow-wrap:anywhere]">{!! $emailHtml !!}</span>
                </p>
            @endisset
        </li>
    @endforeach
</ul>

<p class="mt-8 flex flex-wrap items-baseline gap-x-2 border-y border-slate-200 bg-white px-5 py-4 text-slate-800">
    <x-academics.icon name="contact" class="size-4 shrink-0 self-center text-amber-700" />
    <span><span class="font-semibold tracking-wide text-indigo-950">TEL NO</span>: {{ $tel }}</span>
</p>

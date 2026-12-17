{{-- Sample items for now; later PageController passes $announcements and $events. --}}
@php
    $announcements = $announcements ?? [
        ['date' => 'Month 1, 2027', 'title' => 'Announcement title', 'text' => 'One or two lines about the announcement.'],
        ['date' => 'Month 1, 2027', 'title' => 'Announcement title', 'text' => 'One or two lines about the announcement.'],
        ['date' => 'Month 1, 2027', 'title' => 'Announcement title', 'text' => 'One or two lines about the announcement.'],
    ];
    $events = $events ?? [
        ['slug' => 'sample-event-one', 'month' => 'JAN', 'day' => '15', 'title' => 'Event name', 'place' => 'Venue'],
        ['slug' => 'sample-event-two', 'month' => 'FEB', 'day' => '02', 'title' => 'Event name', 'place' => 'Venue'],
        ['slug' => 'sample-event-three', 'month' => 'FEB', 'day' => '20', 'title' => 'Event name', 'place' => 'Venue'],
    ];
@endphp

<section class="mx-auto grid max-w-6xl gap-12 px-4 py-16 sm:py-20 lg:grid-cols-2">
    <div>
        <x-section-title eyebrow="Announcements" title="What you need to know" />
        <ul class="mt-8 divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white">
            @foreach ($announcements as $item)
                <li class="p-5">
                    <p class="text-sm text-slate-500">{{ $item['date'] }}</p>
                    <p class="mt-1 font-semibold text-slate-900">{{ $item['title'] }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ $item['text'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>

    <div>
        <div class="flex flex-wrap items-end justify-between gap-4">
            <x-section-title eyebrow="Events" title="Upcoming events" />
            <a href="{{ route('events.index') }}" class="font-semibold text-indigo-800 hover:underline">All events <span aria-hidden="true">&rarr;</span></a>
        </div>
        <ul class="mt-8 space-y-3">
            @foreach ($events as $event)
                <li>
                    <a href="{{ route('events.show', $event['slug']) }}"
                        class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition-colors hover:border-indigo-300 focus-visible:outline-2 focus-visible:outline-indigo-700">
                        <span class="flex size-16 shrink-0 flex-col items-center justify-center rounded-xl bg-indigo-950 text-white">
                            <span class="text-xs font-semibold text-amber-300">{{ $event['month'] }}</span>
                            <span class="text-2xl font-bold leading-none">{{ $event['day'] }}</span>
                        </span>
                        <span>
                            <span class="block font-semibold text-slate-900">{{ $event['title'] }}</span>
                            <span class="block text-sm text-slate-600">{{ $event['place'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

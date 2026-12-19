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

<section class="section-reveal border-t border-slate-200/70 bg-white py-16 sm:py-20" aria-label="Announcements and upcoming events">
    <div class="mx-auto grid max-w-6xl grid-cols-1 gap-12 px-4 lg:grid-cols-2">
        <div class="min-w-0">
            <x-section-title eyebrow="Announcements" title="What you need to know" />

            <ul class="mt-8 divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                @foreach ($announcements as $item)
                    <x-announcement-item
                        :date="$item['date']"
                        :title="$item['title']"
                        :text="$item['text']"
                        :href="$item['url'] ?? (isset($item['slug']) ? route('news.show', $item['slug']) : route('news.index'))"
                    />
                @endforeach
            </ul>
        </div>

        <div class="min-w-0">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <x-section-title eyebrow="Events" title="Upcoming events" />
                <a href="{{ route('events.index') }}"
                    class="inline-flex items-center gap-1.5 font-semibold text-indigo-900 underline-offset-4 transition-colors hover:text-indigo-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                    <span>All events</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <ul class="mt-8 space-y-3.5">
                @foreach ($events as $event)
                    <x-event-card
                        :href="route('events.show', $event['slug'])"
                        :month="$event['month']"
                        :day="$event['day']"
                        :title="$event['title']"
                        :place="$event['place']"
                        :time="$event['time'] ?? null"
                    />
                @endforeach
            </ul>
        </div>
    </div>
</section>

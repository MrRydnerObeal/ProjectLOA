{{-- Sample stories for now; later PageController passes $news (latest NewsPost records). --}}
@php
    $news = $news ?? [
        ['slug' => 'sample-news-one', 'date' => 'Month 1, 2027', 'title' => 'Title of a school news story', 'excerpt' => 'A short summary of the story appears here.'],
        ['slug' => 'sample-news-two', 'date' => 'Month 1, 2027', 'title' => 'Title of another news story', 'excerpt' => 'A short summary of the story appears here.'],
        ['slug' => 'sample-news-three', 'date' => 'Month 1, 2027', 'title' => 'Title of a third news story', 'excerpt' => 'A short summary of the story appears here.'],
    ];

    $featuredNews = $news[0] ?? null;
    $secondaryNews = array_slice($news, 1, 2);
@endphp

<section class="section-reveal border-t border-slate-200/70 bg-slate-50 py-16 sm:py-20" aria-label="Latest news">
    <div class="mx-auto max-w-6xl px-4">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <x-section-title eyebrow="News" title="Latest from campus" />
            <a href="{{ route('news.index') }}"
                class="inline-flex items-center gap-1.5 font-semibold text-indigo-900 underline-offset-4 transition-colors hover:text-indigo-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                <span>View all news</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12">
            @if ($featuredNews)
                <div class="lg:col-span-6">
                    <x-news-card :post="$featuredNews" :featured="true" />
                </div>
            @endif

            @if (count($secondaryNews) > 0)
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:col-span-6 lg:grid-cols-1">
                    @foreach ($secondaryNews as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

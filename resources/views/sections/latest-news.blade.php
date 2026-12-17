{{-- Sample stories for now; later PageController passes $news (latest NewsPost records). --}}
@php
    $news = $news ?? [
        ['slug' => 'sample-news-one', 'date' => 'Month 1, 2027', 'title' => 'Title of a school news story', 'excerpt' => 'A short summary of the story appears here.'],
        ['slug' => 'sample-news-two', 'date' => 'Month 1, 2027', 'title' => 'Title of another news story', 'excerpt' => 'A short summary of the story appears here.'],
        ['slug' => 'sample-news-three', 'date' => 'Month 1, 2027', 'title' => 'Title of a third news story', 'excerpt' => 'A short summary of the story appears here.'],
    ];
@endphp

<section class="bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <x-section-title eyebrow="News" title="Latest from campus" />
            <a href="{{ route('news.index') }}" class="font-semibold text-indigo-800 hover:underline">View all news <span aria-hidden="true">&rarr;</span></a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($news as $post)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <x-photo :src="$post['image'] ?? null" :alt="$post['title']" label="News photo" class="aspect-video w-full" />
                    <div class="p-6">
                        <p class="text-sm text-slate-500">{{ $post['date'] }}</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-900">
                            <a href="{{ route('news.show', $post['slug']) }}" class="hover:text-indigo-900 hover:underline">{{ $post['title'] }}</a>
                        </h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $post['excerpt'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

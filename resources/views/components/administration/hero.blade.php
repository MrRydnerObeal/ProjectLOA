{{--
    Banner for the 19 office pages: the site banner, with "Admin and Offices" in the breadcrumb linking back to the directory.
    The link is passed in from here so the shared banner (also used by Academics) needs no change.
--}}
@props(['title', 'intro' => null])

@php
    $directoryLink = new Illuminate\Support\HtmlString(
        '<a href="' . e(route('administration.offices')) . '" class="underline-offset-4 hover:text-white hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">Admin and Offices</a>'
    );
@endphp

<x-academics.hero :module="$directoryLink" :title="$title" :intro="$intro" />

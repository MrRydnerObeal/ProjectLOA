@extends('layouts.app')

@section('title', 'Home - Lyceum of Alabang')

@push('head')
    <link rel="preload" as="image" href="{{ asset('images/splash-bg.jpg') }}" fetchpriority="high">
@endpush

@section('content')
    @include('sections.hero-banner')
    @include('sections.quick-services')
    @include('sections.about-lyceum')
    @include('sections.featured-programs')
    @include('sections.community-extension')
    @include('sections.latest-news')
    @include('sections.announcements')
    @include('sections.campus-gallery')
@endsection

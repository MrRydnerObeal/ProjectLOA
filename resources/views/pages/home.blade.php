@extends('layouts.app')

@section('title', 'Home - Lyceum of Alabang')

@section('content')
    @include('sections.hero-banner')
    @include('sections.quick-services')
    @include('sections.featured-programs')
    @include('sections.latest-news')
    @include('sections.announcements')
@endsection

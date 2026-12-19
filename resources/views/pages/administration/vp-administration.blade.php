@extends('layouts.app')

@section('title', 'VP for Administration - Lyceum of Alabang')

@section('content')
    <x-administration.hero title="Vice President for Administration" intro="A message from the Vice President for Administration." />

    {{-- TODO content: add name="..." and photo="{{ asset('images/...') }}" and write the real message. --}}
    <x-officer-profile position="Vice President for Administration">
        <p>Write the message of the Vice President for Administration here.</p>
        <p>Add more paragraphs as needed.</p>
    </x-officer-profile>
@endsection

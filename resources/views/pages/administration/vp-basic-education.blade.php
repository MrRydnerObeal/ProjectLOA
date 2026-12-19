@extends('layouts.app')

@section('title', 'VP for Basic Education - Lyceum of Alabang')

@section('content')
    <x-administration.hero title="Vice President for Basic Education" intro="A message from the Vice President for Basic Education." />

    {{-- TODO content: add name="..." and photo="{{ asset('images/...') }}" and write the real message. --}}
    <x-officer-profile position="Vice President for Basic Education">
        <p>Write the message of the Vice President for Basic Education here.</p>
        <p>Add more paragraphs as needed.</p>
    </x-officer-profile>
@endsection

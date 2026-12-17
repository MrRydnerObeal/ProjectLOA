@extends('layouts.app')

@section('title', 'VP for Academic Affairs - Lyceum of Alabang')

@section('content')
    <x-page-header module="Administration" title="Vice President for Academic Affairs" intro="A message from the Vice President for Academic Affairs." />

    {{-- TODO content: add name="..." and photo="{{ asset('images/...') }}" and write the real message. --}}
    <x-officer-profile position="Vice President for Academic Affairs">
        <p>Write the message of the Vice President for Academic Affairs here.</p>
        <p>Add more paragraphs as needed.</p>
    </x-officer-profile>
@endsection

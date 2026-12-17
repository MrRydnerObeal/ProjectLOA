@extends('layouts.app')

@section('title', 'Vice President - Lyceum of Alabang')

@section('content')
    <x-page-header module="Administration" title="Vice President" intro="A message from the Vice President." />

    {{-- TODO content: add name="..." and photo="{{ asset('images/...') }}" and write the real message. --}}
    <x-officer-profile position="Vice President">
        <p>Write the message of the Vice President here.</p>
        <p>Add more paragraphs as needed.</p>
    </x-officer-profile>
@endsection

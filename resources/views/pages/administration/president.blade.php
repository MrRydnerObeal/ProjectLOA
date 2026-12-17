@extends('layouts.app')

@section('title', 'President - Lyceum of Alabang')

@section('content')
    <x-page-header module="Administration" title="President" intro="A message from the President of Lyceum of Alabang." />

    {{-- TODO content: add name="..." and photo="{{ asset('images/...') }}" and write the real message. --}}
    <x-officer-profile position="President">
        <p>Write the message of the President here.</p>
        <p>Add more paragraphs as needed.</p>
    </x-officer-profile>
@endsection

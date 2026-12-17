@extends('layouts.app')

@section('title', 'VP for Finance - Lyceum of Alabang')

@section('content')
    <x-page-header module="Administration" title="Vice President for Finance" intro="A message from the Vice President for Finance." />

    {{-- TODO content: add name="..." and photo="{{ asset('images/...') }}" and write the real message. --}}
    <x-officer-profile position="Vice President for Finance">
        <p>Write the message of the Vice President for Finance here.</p>
        <p>Add more paragraphs as needed.</p>
    </x-officer-profile>
@endsection

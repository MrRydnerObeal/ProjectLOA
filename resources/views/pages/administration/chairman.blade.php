@extends('layouts.app')

@section('title', 'Chairman - Lyceum of Alabang')

@section('content')
    <x-page-header module="Administration" title="Chairman of the Board" intro="A message from the head of the Board of Trustees." />

    {{-- TODO content: add name="..." and photo="{{ asset('images/...') }}" and write the real message. --}}
    <x-officer-profile position="Chairman of the Board">
        <p>Write the message of the Chairman of the Board here.</p>
        <p>Add more paragraphs as needed.</p>
    </x-officer-profile>
@endsection

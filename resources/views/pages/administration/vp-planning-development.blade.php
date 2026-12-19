@extends('layouts.app')

@section('title', 'VP for Planning and Development - Lyceum of Alabang')

@section('content')
    <x-administration.hero title="Vice President for Planning and Development" intro="A message from the Vice President for Planning and Development." />

    {{-- TODO content: add name="..." and photo="{{ asset('images/...') }}" and write the real message. --}}
    <x-officer-profile position="Vice President for Planning and Development">
        <p>Write the message of the Vice President for Planning and Development here.</p>
        <p>Add more paragraphs as needed.</p>
    </x-officer-profile>
@endsection

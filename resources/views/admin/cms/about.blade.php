@extends('layouts.admin')

@section('title', 'About Us')
@section('heading', 'About Us Content')

{{-- Front-end only. TODO backend: AboutCmsController saves these and AboutController shows them. --}}
@section('content')
    <form method="POST" action="#" class="space-y-6">
        @csrf

        <x-admin.panel title="Philosophy">
            <div class="space-y-5">
                <x-field label="Vision" name="vision" type="textarea" rows="3" />
                <x-field label="Mission" name="mission" type="textarea" rows="3" />
                <x-field label="Core values" name="core_values" type="textarea" rows="4" hint="One value per line." />
            </div>
        </x-admin.panel>

        <x-admin.panel title="Background">
            <x-field label="History" name="history" type="textarea" rows="6" />
        </x-admin.panel>

        <x-admin.panel title="The Hymn">
            <x-field label="Lyrics" name="hymn" type="textarea" rows="8" hint="Leave a blank line between stanzas." />
        </x-admin.panel>

        <x-admin.panel title="Data Privacy Notice">
            <x-field label="Privacy notice" name="privacy" type="textarea" rows="8" />
        </x-admin.panel>

        <x-admin.panel title="Board of Trustees" flush>
            <x-slot:actions>
                <x-admin.button>Add trustee</x-admin.button>
            </x-slot:actions>
            <x-admin.table :headings="['Name', 'Position', 'Order']" :rows="[
                ['Name', 'Chairman of the Board', '1'],
                ['Name', 'Vice Chairman', '2'],
            ]" />
        </x-admin.panel>

        <div class="flex justify-end">
            <x-admin.button type="submit">Save changes</x-admin.button>
        </div>
    </form>
@endsection

@extends('layouts.admin')

@section('title', 'Student Life')
@section('heading', 'Student Life Content')

{{-- Front-end only. TODO backend: StudentLifeCmsController manages Organization and Achievement records. --}}
@section('content')
    <x-admin.panel title="Organizations" flush>
        <x-slot:actions>
            <x-admin.button>Add organization</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Organization', 'Category', 'Adviser']" :rows="[
            ['Student Council', 'Governance', 'Adviser name'],
            ['Organization name', 'Academic', 'Adviser name'],
        ]" />
    </x-admin.panel>

    <x-admin.panel title="Achievements" flush>
        <x-slot:actions>
            <x-admin.button>Add achievement</x-admin.button>
        </x-slot:actions>
        <x-admin.table :headings="['Award', 'Student / Team', 'Year']" :rows="[
            ['Award or competition name', 'Student or team name', '2027'],
        ]" />
    </x-admin.panel>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-admin.panel title="Activities" flush>
            <x-slot:actions>
                <x-admin.button>Add activity</x-admin.button>
            </x-slot:actions>
            <x-admin.table :headings="['Activity', 'Month']" :rows="[
                ['Foundation Week', 'Month'],
                ['Intramurals', 'Month'],
            ]" />
        </x-admin.panel>

        <x-admin.panel title="Publications" flush>
            <x-slot:actions>
                <x-admin.button>Add publication</x-admin.button>
            </x-slot:actions>
            <x-admin.table :headings="['Publication', 'Type']" :rows="[
                ['Official student newspaper', 'Newspaper'],
                ['Yearbook', 'Yearbook'],
            ]" />
        </x-admin.panel>
    </div>
@endsection

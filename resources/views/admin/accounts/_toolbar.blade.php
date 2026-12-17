{{-- Search + filter row above the account tables. Pass $placeholder and $filters (list of options). --}}
<form method="GET" class="flex flex-wrap items-end gap-3">
    <div class="min-w-60 flex-1">
        <label for="q" class="sr-only">Search</label>
        <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="{{ $placeholder }}"
            class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-600 focus:outline-2 focus:outline-indigo-600/30">
    </div>
    <div>
        <label for="filter" class="sr-only">Filter</label>
        <select id="filter" name="filter" class="block rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
            @foreach ($filters as $option)
                <option @selected(request('filter') === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>
    <x-admin.button type="submit" variant="secondary">Search</x-admin.button>
</form>

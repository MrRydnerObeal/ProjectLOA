{{-- Simple admin table. :headings = column names; :rows = list of rows (each a list of cells).
     Every row gets Edit / Delete buttons unless :actions="false". --}}
@props(['headings', 'rows', 'actions' => true])

<div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                @foreach ($headings as $heading)
                    <th scope="col" class="px-6 py-3 font-semibold whitespace-nowrap">{{ $heading }}</th>
                @endforeach
                @if ($actions)
                    <th scope="col" class="px-6 py-3"><span class="sr-only">Actions</span></th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($rows as $row)
                <tr class="hover:bg-slate-50">
                    @foreach ($row as $cell)
                        <td class="px-6 py-3 {{ $loop->first ? 'font-medium text-slate-900' : 'text-slate-600' }}">{{ $cell }}</td>
                    @endforeach
                    @if ($actions)
                        <td class="px-6 py-3 text-right whitespace-nowrap">
                            <button type="button" class="font-medium text-indigo-800 hover:underline">Edit</button>
                            <button type="button" class="ml-3 font-medium text-red-700 hover:underline">Delete</button>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) + ($actions ? 1 : 0) }}" class="px-6 py-10 text-center text-slate-500">Nothing here yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

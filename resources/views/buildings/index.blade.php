<x-app-layout>
@section('title', __('app.buildings.title'))
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">{{ __('app.buildings.title') }}</h2>
        <a href="{{ route('buildings.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-plus mr-1"></i>{{ __('app.buildings.add') }}
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.buildings.name') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.buildings.code') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.buildings.address') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.buildings.total_rooms') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($buildings as $building)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('buildings.show', $building) }}" class="hover:text-blue-600">{{ $building->name }}</a>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $building->code }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $building->address }}</td>
                    <td class="px-4 py-3 text-center">{{ $building->rooms_count ?? $building->rooms->count() }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('buildings.show', $building) }}" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded"><i class="fa fa-eye text-xs"></i></a>
                            <a href="{{ route('buildings.edit', $building) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('buildings.destroy', $building) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('app.common.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">{{ __('app.buildings.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($buildings->hasPages())
    <div>{{ $buildings->links() }}</div>
    @endif
</div>
</x-app-layout>

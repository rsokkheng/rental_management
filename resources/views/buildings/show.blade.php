<x-app-layout>
@section('title', $building->name)
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('buildings.index') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>{{ __('app.buildings.title') }}</a>
            <h2 class="text-lg font-semibold text-gray-800 mt-1">{{ $building->name }}</h2>
        </div>
        <a href="{{ route('buildings.edit', $building) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-edit mr-1"></i>{{ __('app.common.edit') }}
        </a>
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">{{ __('app.buildings.total_floors') }}</p>
            <p class="text-3xl font-bold text-blue-600">{{ $building->total_floors }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">{{ __('app.buildings.total_rooms') }}</p>
            <p class="text-3xl font-bold text-sky-600">{{ $building->rooms->count() }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">{{ __('app.common.status') }}</p>
            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $building->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                {{ $building->is_active ? __('app.common.active') : __('app.common.inactive') }}
            </span>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800"><i class="fa fa-door-open text-blue-500 mr-2"></i>{{ __('app.buildings.rooms_in_building') }}</h3>
            <a href="{{ route('rooms.create', ['building_id' => $building->id]) }}" class="text-xs px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg hover:bg-blue-50">
                <i class="fa fa-plus mr-1"></i>{{ __('app.rooms.add') }}
            </a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.rooms.room_number') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.rooms.type') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.rooms.floor') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.rooms.price') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($building->rooms as $room)
                @php $sc = ['available'=>'bg-green-100 text-green-700','occupied'=>'bg-blue-100 text-blue-700','maintenance'=>'bg-amber-100 text-amber-700','inactive'=>'bg-gray-100 text-gray-600'] @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ $room->room_number }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $room->roomType->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-center">{{ $room->floor }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($room->price_per_month) }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $sc[$room->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.rooms.status_'.$room->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('rooms.show', $room) }}" class="text-sky-600 hover:text-sky-700"><i class="fa fa-eye text-xs"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">{{ __('app.rooms.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>

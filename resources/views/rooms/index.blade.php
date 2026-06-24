<x-app-layout>
@section('title', __('app.rooms.title'))
<div class="space-y-4">
    <div class="bg-white rounded-xl shadow-sm p-4">
        <form class="flex flex-wrap gap-3 items-end" method="GET">
            <div>
                <label class="block text-xs text-gray-500 mb-1">{{ __('app.rooms.room_number') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('app.common.search') }}"
                       class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-36">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">{{ __('app.common.status') }}</label>
                <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">{{ __('app.common.all') }}</option>
                    @foreach(['available','occupied','maintenance','inactive'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ __('app.rooms.status_'.$s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">{{ __('app.rooms.type') }}</label>
                <select name="room_type_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">{{ __('app.common.all') }}</option>
                    @foreach($roomTypes as $type)
                    <option value="{{ $type->id }}" {{ request('room_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm font-medium hover:bg-gray-900">
                    <i class="fa fa-filter mr-1"></i>{{ __('app.common.filter') }}
                </button>
                <a href="{{ route('rooms.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50">{{ __('app.common.reset') }}</a>
            </div>
            <div class="ml-auto">
                <a href="{{ route('rooms.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <i class="fa fa-plus mr-1"></i>{{ __('app.rooms.add') }}
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.rooms.room_number') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.building') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.rooms.type') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.rooms.floor') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.rooms.price') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rooms as $room)
                @php $sc = ['available'=>'bg-green-100 text-green-700','occupied'=>'bg-blue-100 text-blue-700','maintenance'=>'bg-amber-100 text-amber-700','inactive'=>'bg-gray-100 text-gray-600'] @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('rooms.show', $room) }}" class="text-blue-600 hover:text-blue-700">{{ $room->room_number }}</a>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $room->building->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $room->roomType->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-center">{{ $room->floor }}</td>
                    <td class="px-4 py-3 text-right font-medium">${{ number_format($room->price_per_month) }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $sc[$room->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.rooms.status_'.$room->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('rooms.show', $room) }}" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded"><i class="fa fa-eye text-xs"></i></a>
                            <a href="{{ route('rooms.edit', $room) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('app.common.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">{{ __('app.rooms.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($rooms->hasPages())
    <div>{{ $rooms->links() }}</div>
    @endif
</div>
</x-app-layout>

<x-app-layout>
@section('title', __('app.room_types.title'))
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">{{ __('app.room_types.title') }}</h2>
        <a href="{{ route('room-types.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-plus mr-1"></i>{{ __('app.room_types.add') }}
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.room_types.name') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.description') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.room_types.capacity') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.room_types.base_price') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.room_types.rooms') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($roomTypes as $type)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ $type->name }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ Str::limit($type->description, 60) ?? '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs bg-sky-100 text-sky-700">{{ $type->capacity }} {{ __('app.room_types.pax') }}</span>
                    </td>
                    <td class="px-4 py-3 text-right font-medium">${{ number_format($type->base_price) }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs bg-blue-100 text-blue-700">{{ $type->rooms_count }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('room-types.edit', $type) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('room-types.destroy', $type) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('app.common.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">{{ __('app.room_types.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($roomTypes->hasPages())
    <div>{{ $roomTypes->links() }}</div>
    @endif
</div>
</x-app-layout>

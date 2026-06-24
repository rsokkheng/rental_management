<x-app-layout>
@section('title', __('app.room_types.edit'))
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-800">{{ __('app.room_types.edit') }}: {{ $roomType->name }}</h2>
        <a href="{{ route('room-types.index') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>{{ __('app.common.back') }}</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('room-types.update', $roomType) }}" method="POST">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.room_types.name') }} <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $roomType->name) }}" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.room_types.capacity') }} <span class="text-red-500">*</span></label>
                        <input type="number" name="capacity" value="{{ old('capacity', $roomType->capacity) }}" min="1" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.room_types.base_price') }} <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                        <input type="number" name="base_price" value="{{ old('base_price', $roomType->base_price) }}" step="0.01" min="0" required
                               class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.common.description') }}</label>
                    <textarea name="description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $roomType->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('app.room_types.amenities') }}</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                        @foreach(['WiFi','Air Conditioning','Private Bathroom','TV','Kitchen','Balcony','Parking','Gym','Swimming Pool','Laundry'] as $amenity)
                        @php $val = strtolower(str_replace(' ', '_', $amenity)) @endphp
                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="checkbox" name="amenities[]" value="{{ $val }}"
                                   {{ in_array($val, old('amenities', $roomType->amenities ?? [])) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600">
                            {{ $amenity }}
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <i class="fa fa-save mr-1"></i>{{ __('app.room_types.update') }}
                </button>
                <a href="{{ route('room-types.index') }}" class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">{{ __('app.common.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>

<x-app-layout>
@section('title', 'Edit Meter Reading')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Edit Meter Reading</h2>
            <p class="text-sm text-gray-500">{{ optional(optional($meterReading->contract)->room)->room_number ?? '' }} — {{ \Carbon\Carbon::parse($meterReading->reading_month)->format('M Y') }}</p>
        </div>
        <a href="{{ route('meter-readings.show', $meterReading) }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>Back</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('meter-readings.update', $meterReading) }}" method="POST">
            @csrf @method('PUT')

            <div class="border border-sky-200 rounded-xl overflow-hidden mb-4">
                <div class="bg-sky-50 px-4 py-2.5 text-sm font-semibold text-sky-700">
                    <i class="fa fa-water mr-2"></i>Water Meter
                </div>
                <div class="p-4 grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Previous Reading (m³)</label>
                        <input type="number" name="water_previous" value="{{ old('water_previous', $meterReading->water_previous) }}" step="0.01" min="0"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Current Reading (m³)</label>
                        <input type="number" name="water_current" value="{{ old('water_current', $meterReading->water_current) }}" step="0.01" min="0"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Rate ($/m³)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                            <input type="number" name="water_rate" value="{{ old('water_rate', $meterReading->water_rate) }}" step="0.0001" min="0"
                                   class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
                        </div>
                    </div>
                </div>
            </div>

            <div class="border border-amber-200 rounded-xl overflow-hidden mb-4">
                <div class="bg-amber-50 px-4 py-2.5 text-sm font-semibold text-amber-700">
                    <i class="fa fa-bolt mr-2"></i>Electricity Meter
                </div>
                <div class="p-4 grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Previous Reading (kWh)</label>
                        <input type="number" name="electricity_previous" value="{{ old('electricity_previous', $meterReading->electricity_previous) }}" step="0.01" min="0"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Current Reading (kWh)</label>
                        <input type="number" name="electricity_current" value="{{ old('electricity_current', $meterReading->electricity_current) }}" step="0.01" min="0"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Rate ($/kWh)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                            <input type="number" name="electricity_rate" value="{{ old('electricity_rate', $meterReading->electricity_rate) }}" step="0.0001" min="0"
                                   class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes', $meterReading->notes) }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                    <i class="fa fa-save mr-1"></i>Update
                </button>
                <a href="{{ route('meter-readings.show', $meterReading) }}" class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>

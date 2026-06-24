<x-app-layout>
@section('title', 'Meter Reading Detail')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Reading — {{ \Carbon\Carbon::parse($meterReading->reading_month)->format('F Y') }}</h2>
            <p class="text-sm text-gray-500">{{ optional(optional(optional($meterReading->contract)->room)->building)->name ?? '' }} — Room {{ optional(optional($meterReading->contract)->room)->room_number ?? '' }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('meter-readings.edit', $meterReading) }}" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                <i class="fa fa-edit mr-1"></i>Edit
            </a>
            <a href="{{ route('meter-readings.index') }}" class="px-3 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div class="border border-sky-200 rounded-xl overflow-hidden">
            <div class="bg-sky-50 px-4 py-2.5 text-sm font-semibold text-sky-700">
                <i class="fa fa-water mr-2"></i>Water
            </div>
            <div class="p-4">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Previous</dt><dd>{{ number_format($meterReading->water_previous, 2) }} m³</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Current</dt><dd>{{ number_format($meterReading->water_current, 2) }} m³</dd></div>
                    <div class="flex justify-between border-t border-gray-100 pt-2 font-semibold"><dt>Usage</dt><dd>{{ number_format($meterReading->water_usage, 2) }} m³</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Rate</dt><dd>${{ number_format($meterReading->water_rate, 4) }}/m³</dd></div>
                    <div class="flex justify-between font-bold text-sky-600"><dt>Charge</dt><dd>${{ number_format($meterReading->water_charge, 2) }}</dd></div>
                </dl>
            </div>
        </div>

        <div class="border border-amber-200 rounded-xl overflow-hidden">
            <div class="bg-amber-50 px-4 py-2.5 text-sm font-semibold text-amber-700">
                <i class="fa fa-bolt mr-2"></i>Electricity
            </div>
            <div class="p-4">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Previous</dt><dd>{{ number_format($meterReading->electricity_previous, 2) }} kWh</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Current</dt><dd>{{ number_format($meterReading->electricity_current, 2) }} kWh</dd></div>
                    <div class="flex justify-between border-t border-gray-100 pt-2 font-semibold"><dt>Usage</dt><dd>{{ number_format($meterReading->electricity_usage, 2) }} kWh</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Rate</dt><dd>${{ number_format($meterReading->electricity_rate, 4) }}/kWh</dd></div>
                    <div class="flex justify-between font-bold text-amber-600"><dt>Charge</dt><dd>${{ number_format($meterReading->electricity_charge, 2) }}</dd></div>
                </dl>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 text-sm">
        <dl class="space-y-2">
            <div class="flex"><dt class="w-32 text-gray-500">Tenant</dt><dd class="font-medium">{{ optional(optional($meterReading->contract)->tenant)->name ?? '—' }}</dd></div>
            <div class="flex"><dt class="w-32 text-gray-500">Contract</dt>
                <dd><a href="{{ route('contracts.show', $meterReading->contract) }}" class="text-blue-600 hover:underline">{{ optional($meterReading->contract)->contract_number }}</a></dd>
            </div>
            <div class="flex"><dt class="w-32 text-gray-500">Recorded By</dt><dd>{{ optional($meterReading->recorder)->name ?? '—' }}</dd></div>
            @if($meterReading->notes)
            <div class="flex"><dt class="w-32 text-gray-500">Notes</dt><dd>{{ $meterReading->notes }}</dd></div>
            @endif
        </dl>
    </div>
</div>
</x-app-layout>

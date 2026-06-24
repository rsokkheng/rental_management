<x-app-layout>
@section('title', 'Meter Readings')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">Meter Readings</h2>
        <a href="{{ route('meter-readings.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-plus mr-1"></i>Record Reading
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Month</th>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-right">Water Usage</th>
                    <th class="px-4 py-3 text-right">Water Charge</th>
                    <th class="px-4 py-3 text-right">Elec. Usage</th>
                    <th class="px-4 py-3 text-right">Elec. Charge</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($readings as $reading)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ \Carbon\Carbon::parse($reading->reading_month)->format('M Y') }}</td>
                    <td class="px-4 py-3">
                        <span class="font-medium">{{ optional($reading->room)->room_number ?? '—' }}</span>
                        <span class="text-gray-400 text-xs ml-1">{{ optional(optional($reading->room)->building)->name ?? '' }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ optional(optional($reading->contract)->tenant)->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-right">{{ number_format($reading->water_usage, 2) }} m³</td>
                    <td class="px-4 py-3 text-right font-medium text-sky-600">${{ number_format($reading->water_charge, 2) }}</td>
                    <td class="px-4 py-3 text-right">{{ number_format($reading->electricity_usage, 2) }} kWh</td>
                    <td class="px-4 py-3 text-right font-medium text-amber-600">${{ number_format($reading->electricity_charge, 2) }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('meter-readings.show', $reading) }}" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded" title="View"><i class="fa fa-eye text-xs"></i></a>
                            <a href="{{ route('meter-readings.edit', $reading) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded" title="Edit"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('meter-readings.destroy', $reading) }}" method="POST" class="inline" onsubmit="return confirm('Delete reading?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded" title="Delete"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">No meter readings recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($readings->hasPages())
    <div>{{ $readings->links() }}</div>
    @endif
</div>
</x-app-layout>

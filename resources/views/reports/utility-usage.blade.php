<x-app-layout>
@section('title', 'Utility Usage Report')
<div class="space-y-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('reports.index') }}" class="text-sm text-gray-400 hover:text-gray-600"><i class="fa fa-arrow-left mr-1"></i>Reports</a>
        <h2 class="text-lg font-semibold text-gray-800">Utility Usage Report — {{ $year }}</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-4">
        <form method="GET" class="flex items-center gap-3">
            <label class="text-sm font-medium text-gray-700">Year:</label>
            <select name="year" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
                @for($y = now()->year; $y >= now()->year - 4; $y--)
                <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Month</th>
                    <th class="px-4 py-3 text-right">Readings</th>
                    <th class="px-4 py-3 text-right">Water (m³)</th>
                    <th class="px-4 py-3 text-right">Water Charges</th>
                    <th class="px-4 py-3 text-right">Elec. (kWh)</th>
                    <th class="px-4 py-3 text-right">Elec. Charges</th>
                    <th class="px-4 py-3 text-right">Total Charges</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($usageData as $row)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ \Carbon\Carbon::create($year, $row->month)->format('F') }}</td>
                    <td class="px-4 py-3 text-right text-gray-400">{{ $row->reading_count }}</td>
                    <td class="px-4 py-3 text-right text-sky-600">{{ number_format($row->total_water, 2) }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($row->water_charges, 2) }}</td>
                    <td class="px-4 py-3 text-right text-amber-600">{{ number_format($row->total_electricity, 2) }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($row->electricity_charges, 2) }}</td>
                    <td class="px-4 py-3 text-right font-medium">${{ number_format($row->water_charges + $row->electricity_charges, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">No utility data for {{ $year }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>

<x-app-layout>
@section('title', 'Monthly Income Report')
<div class="space-y-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('reports.index') }}" class="text-sm text-gray-400 hover:text-gray-600"><i class="fa fa-arrow-left mr-1"></i>Reports</a>
        <h2 class="text-lg font-semibold text-gray-800">Monthly Income — {{ $year }}</h2>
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
                    <th class="px-4 py-3 text-right">Invoiced</th>
                    <th class="px-4 py-3 text-right">Collected</th>
                    <th class="px-4 py-3 text-right">Outstanding</th>
                    <th class="px-4 py-3 text-right">Invoices</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @php $totalInvoiced = 0; $totalCollected = 0; @endphp
                @foreach($monthlyData as $row)
                @php $totalInvoiced += $row->total_invoiced; $totalCollected += $row->total_paid; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ \Carbon\Carbon::create($year, $row->month)->format('F') }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($row->total_invoiced, 2) }}</td>
                    <td class="px-4 py-3 text-right font-medium text-emerald-600">${{ number_format($row->total_paid, 2) }}</td>
                    <td class="px-4 py-3 text-right text-red-500">${{ number_format($row->total_invoiced - $row->total_paid, 2) }}</td>
                    <td class="px-4 py-3 text-right text-gray-500">{{ $row->invoice_count }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50 font-semibold border-t-2 border-gray-200">
                <tr>
                    <td class="px-4 py-3">Total</td>
                    <td class="px-4 py-3 text-right">${{ number_format($totalInvoiced, 2) }}</td>
                    <td class="px-4 py-3 text-right text-emerald-600">${{ number_format($totalCollected, 2) }}</td>
                    <td class="px-4 py-3 text-right text-red-500">${{ number_format($totalInvoiced - $totalCollected, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
</x-app-layout>

<x-app-layout>
@section('title', 'Payment Report')
<div class="space-y-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('reports.index') }}" class="text-sm text-gray-400 hover:text-gray-600"><i class="fa fa-arrow-left mr-1"></i>Reports</a>
        <h2 class="text-lg font-semibold text-gray-800">Payment Report</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-4">
        <form method="GET" class="flex items-end gap-3">
            <div>
                <label class="block text-xs text-gray-600 mb-1">From Date</label>
                <input type="date" name="from" value="{{ $from }}" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs text-gray-600 mb-1">To Date</label>
                <input type="date" name="to" value="{{ $to }}" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                <i class="fa fa-search mr-1"></i>Filter
            </button>
        </form>
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <div class="text-3xl font-bold text-emerald-600">${{ number_format($payments->sum('amount'), 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Collected</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <div class="text-3xl font-bold text-gray-800">{{ $payments->total() }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Transactions</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <div class="text-3xl font-bold text-blue-600">${{ number_format($payments->count() > 0 ? $payments->sum('amount') / $payments->total() : 0, 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">Avg. per Transaction</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Invoice</th>
                    <th class="px-4 py-3 text-right">Amount</th>
                    <th class="px-4 py-3 text-left">Method</th>
                    <th class="px-4 py-3 text-left">Received By</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($payments as $payment)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $payment->payment_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 font-medium">{{ optional(optional($payment->contract)->tenant)->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ optional(optional($payment->contract)->room)->room_number ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @if($payment->invoice)
                        <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-blue-600 hover:underline text-xs">{{ $payment->invoice->invoice_number }}</a>
                        @else —@endif
                    </td>
                    <td class="px-4 py-3 text-right font-bold text-emerald-600">${{ number_format($payment->amount, 2) }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ str_replace('_', ' ', ucfirst($payment->payment_method)) }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ optional($payment->receiver)->name ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">No payments in selected period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
    <div>{{ $payments->links() }}</div>
    @endif
</div>
</x-app-layout>

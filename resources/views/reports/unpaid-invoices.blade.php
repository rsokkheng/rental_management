<x-app-layout>
@section('title', 'Unpaid Invoices Report')
<div class="space-y-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('reports.index') }}" class="text-sm text-gray-400 hover:text-gray-600"><i class="fa fa-arrow-left mr-1"></i>Reports</a>
        <h2 class="text-lg font-semibold text-gray-800">Unpaid Invoices Report</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-4">
        <form method="GET" class="flex items-center gap-3">
            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                <input type="checkbox" name="overdue_only" value="1" {{ request('overdue_only')?'checked':'' }} onchange="this.form.submit()" class="rounded border-gray-300 text-blue-600">
                Overdue only
            </label>
        </form>
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <div class="text-3xl font-bold text-red-500">{{ $invoices->total() }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Unpaid</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <div class="text-3xl font-bold text-red-500">${{ number_format($invoices->sum('total_amount') - $invoices->sum('paid_amount'), 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Outstanding</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <div class="text-3xl font-bold text-amber-500">{{ $invoices->where('due_date', '<', now())->count() }}</div>
            <div class="text-sm text-gray-500 mt-1">Overdue</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Invoice #</th>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Month</th>
                    <th class="px-4 py-3 text-left">Due Date</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-right">Balance</th>
                    <th class="px-4 py-3 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($invoices as $invoice)
                @php $overdue = $invoice->due_date < now() @endphp
                <tr class="{{ $overdue ? 'bg-red-50' : 'hover:bg-gray-50' }}">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:underline">{{ $invoice->invoice_number }}</a>
                    </td>
                    <td class="px-4 py-3">{{ optional(optional($invoice->contract)->tenant)->name ?? '—' }}</td>
                    <td class="px-4 py-3">{{ optional(optional($invoice->contract)->room)->room_number ?? '—' }}</td>
                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($invoice->invoice_month)->format('M Y') }}</td>
                    <td class="px-4 py-3 {{ $overdue ? 'text-red-600 font-medium' : '' }}">
                        {{ $invoice->due_date->format('d M Y') }}
                        @if($overdue)<span class="ml-1 px-1.5 py-0.5 rounded-full text-xs bg-red-100 text-red-700">Overdue</span>@endif
                    </td>
                    <td class="px-4 py-3 text-right">${{ number_format($invoice->total_amount, 2) }}</td>
                    <td class="px-4 py-3 text-right font-bold text-red-500">${{ number_format($invoice->remaining_amount, 2) }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $invoice->status==='partial'?'bg-amber-100 text-amber-700':'bg-red-100 text-red-700' }}">{{ ucfirst($invoice->status) }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">No unpaid invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($invoices->hasPages())
    <div>{{ $invoices->links() }}</div>
    @endif
</div>
</x-app-layout>

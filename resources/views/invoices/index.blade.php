<x-app-layout>
@section('title', __('app.invoices.title'))
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">{{ __('app.invoices.title') }}</h2>
        <a href="{{ route('invoices.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-plus mr-1"></i>{{ __('app.invoices.add') }}
        </a>
    </div>

    <form method="GET" action="{{ route('invoices.index') }}" class="flex flex-wrap items-center gap-3 bg-white rounded-xl shadow-sm px-4 py-3">
        <div class="flex items-center gap-2 flex-1 min-w-48">
            <i class="fa fa-calendar text-gray-400 text-sm"></i>
            <input type="month" name="month" value="{{ request('month') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex items-center gap-2">
            <i class="fa fa-filter text-gray-400 text-sm"></i>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">{{ __('app.common.all_status') }}</option>
                <option value="unpaid"  {{ request('status')==='unpaid'  ? 'selected' : '' }}>{{ __('app.invoices.status_unpaid') }}</option>
                <option value="partial" {{ request('status')==='partial' ? 'selected' : '' }}>{{ __('app.invoices.status_partial') }}</option>
                <option value="paid"    {{ request('status')==='paid'    ? 'selected' : '' }}>{{ __('app.invoices.status_paid') }}</option>
                <option value="cancelled" {{ request('status')==='cancelled' ? 'selected' : '' }}>{{ __('app.invoices.status_cancelled') }}</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-1.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-search mr-1"></i>{{ __('app.common.filter') }}
        </button>
        @if(request('month') || request('status'))
        <a href="{{ route('invoices.index') }}" class="px-4 py-1.5 bg-gray-100 text-gray-600 rounded-lg text-sm hover:bg-gray-200">
            <i class="fa fa-xmark mr-1"></i>{{ __('app.common.clear') }}
        </a>
        @endif
    </form>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.invoices.number') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.tenant') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.room') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.month') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.invoices.due_date') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.invoices.total') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.invoices.balance') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($invoices as $invoice)
                @php $overdue = $invoice->due_date < now() && $invoice->status !== 'paid' @endphp
                <tr class="{{ $overdue ? 'bg-red-50' : 'hover:bg-gray-50' }}">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:underline">{{ $invoice->invoice_number }}</a>
                    </td>
                    <td class="px-4 py-3">{{ optional(optional($invoice->contract)->tenant)->name ?? '—' }}</td>
                    <td class="px-4 py-3">{{ optional(optional($invoice->contract)->room)->room_number ?? '—' }}</td>
                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($invoice->invoice_month)->format('M Y') }}</td>
                    <td class="px-4 py-3 {{ $overdue ? 'text-red-600 font-medium' : '' }}">{{ $invoice->due_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($invoice->total_amount, 2) }}</td>
                    <td class="px-4 py-3 text-right font-semibold">${{ number_format($invoice->remaining_amount, 2) }}</td>
                    <td class="px-4 py-3 text-center">
                        @php $sc=['unpaid'=>'bg-red-100 text-red-700','partial'=>'bg-amber-100 text-amber-700','paid'=>'bg-green-100 text-green-700'] @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $sc[$invoice->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.invoices.status_'.$invoice->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('invoices.show', $invoice) }}" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded"><i class="fa fa-eye text-xs"></i></a>
                            <a href="{{ route('invoices.edit', $invoice) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('app.common.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="px-4 py-8 text-center text-gray-400">{{ __('app.invoices.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($invoices->hasPages())
    <div>{{ $invoices->links() }}</div>
    @endif
</div>
</x-app-layout>

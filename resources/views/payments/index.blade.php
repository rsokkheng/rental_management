<x-app-layout>
@section('title', __('app.payments.title'))
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">{{ __('app.payments.title') }}</h2>
            <p class="text-sm text-gray-500">{{ __('app.payments.this_month') }}: <span class="font-semibold text-emerald-600">${{ number_format($totalPaid, 2) }}</span></p>
        </div>
        <a href="{{ route('payments.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
            <i class="fa fa-plus mr-1"></i>{{ __('app.payments.record') }}
        </a>
    </div>

    <form method="GET" action="{{ route('payments.index') }}" class="flex flex-wrap items-center gap-3 bg-white rounded-xl shadow-sm px-4 py-3">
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
            </select>
        </div>
        <button type="submit" class="px-4 py-1.5 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
            <i class="fa fa-search mr-1"></i>{{ __('app.common.filter') }}
        </button>
        @if(request('month') || request('status'))
        <a href="{{ route('payments.index') }}" class="px-4 py-1.5 bg-gray-100 text-gray-600 rounded-lg text-sm hover:bg-gray-200">
            <i class="fa fa-xmark mr-1"></i>{{ __('app.common.clear') }}
        </a>
        @endif
    </form>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.common.date') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.tenant') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.room') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.invoices.number') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.invoices.amount') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.payments.method') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.payments.reference') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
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
                        <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-blue-600 hover:underline">{{ $payment->invoice->invoice_number }}</a>
                        @else —
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right font-bold text-emerald-600">${{ number_format($payment->amount, 2) }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ str_replace('_', ' ', ucfirst($payment->payment_method)) }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $payment->reference_number ?? '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('payments.show', $payment) }}" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded"><i class="fa fa-eye text-xs"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">{{ __('app.payments.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
    <div>{{ $payments->links() }}</div>
    @endif
</div>
</x-app-layout>

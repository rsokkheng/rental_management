<x-app-layout>
@section('title', $invoice->invoice_number)
@php $isc=['paid'=>'bg-green-100 text-green-700','partial'=>'bg-yellow-100 text-yellow-700','cancelled'=>'bg-gray-100 text-gray-600','unpaid'=>'bg-red-100 text-red-700'] @endphp
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('invoices.index') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>{{ __('app.invoices.title') }}</a>
            <h2 class="text-lg font-semibold text-gray-800 mt-1">{{ $invoice->invoice_number }}</h2>
            <p class="text-sm text-gray-500">{{ $invoice->invoice_month->format('F Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-2 py-1 rounded-full text-sm font-medium {{ $isc[$invoice->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.invoices.status_'.$invoice->status) }}</span>
            @if($invoice->status !== 'paid')
            <a href="{{ route('payments.create', ['invoice_id' => $invoice->id]) }}" class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
                <i class="fa fa-money-bill mr-1"></i>{{ __('app.payments.record') }}
            </a>
            @endif
            <a href="{{ route('invoices.print', $invoice) }}?noprint=1" target="_blank"
               class="px-3 py-2 bg-gray-700 text-white rounded-lg text-sm font-medium hover:bg-gray-800">
                <i class="fa fa-print mr-1"></i>{{ __('app.common.print') }}
            </a>
            <a href="{{ route('invoices.edit', $invoice) }}" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                <i class="fa fa-edit mr-1"></i>{{ __('app.common.edit') }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ __('app.invoices.invoice') }}</h3>
                    <p class="text-sm text-gray-500">{{ $invoice->invoice_number }}</p>
                </div>
                <div class="text-right text-sm">
                    <div class="text-gray-500">{{ __('app.invoices.invoice_date') }}: <span class="text-gray-800">{{ $invoice->created_at->format('d M Y') }}</span></div>
                    <div class="text-gray-500">{{ __('app.invoices.due_date') }}: <span class="{{ $invoice->due_date->isPast() && $invoice->status !== 'paid' ? 'text-red-600 font-medium' : 'text-gray-800' }}">{{ $invoice->due_date->format('d M Y') }}</span></div>
                </div>
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-5 text-sm">
                <p class="font-medium text-gray-800">{{ optional(optional($invoice->contract)->tenant)->name ?? '—' }}</p>
                <p class="text-gray-500">{{ __('app.common.room') }} {{ optional(optional($invoice->contract)->room)->room_number ?? '—' }} — {{ optional(optional(optional($invoice->contract)->room)->building)->name ?? '' }}</p>
                <p class="text-gray-500">{{ optional(optional(optional($invoice->contract)->tenant))->phone ?? '' }}</p>
            </div>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b-2 border-gray-200">
                        <th class="pb-2 text-left text-gray-500 font-medium">{{ __('app.common.description') }}</th>
                        <th class="pb-2 text-right text-gray-500 font-medium">{{ __('app.invoices.amount') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($invoice->items as $item)
                    <tr>
                        <td class="py-2.5">{{ $item->description }}</td>
                        <td class="py-2.5 text-right {{ $item->amount < 0 ? 'text-emerald-600' : '' }}">${{ number_format($item->amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-gray-200 font-bold">
                        <td class="pt-3">{{ __('app.invoices.total') }}</td>
                        <td class="pt-3 text-right text-lg">${{ number_format($invoice->total_amount, 2) }}</td>
                    </tr>
                    @if($invoice->paid_amount > 0)
                    <tr>
                        <td class="pt-1 text-emerald-600">{{ __('app.invoices.paid') }}</td>
                        <td class="pt-1 text-right text-emerald-600">-${{ number_format($invoice->paid_amount, 2) }}</td>
                    </tr>
                    <tr class="font-bold">
                        <td class="pt-1 text-red-600">{{ __('app.invoices.balance') }}</td>
                        <td class="pt-1 text-right text-red-600">${{ number_format($invoice->remaining_amount, 2) }}</td>
                    </tr>
                    @endif
                </tfoot>
            </table>

            @if($invoice->notes)
            <p class="text-sm text-gray-500 italic mt-4">{{ __('app.tenants.notes') }}: {{ $invoice->notes }}</p>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 text-sm font-semibold text-gray-700">
                <i class="fa fa-history mr-2 text-emerald-500"></i>{{ __('app.payments.history') }}
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($invoice->payments as $payment)
                <div class="px-4 py-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">{{ $payment->payment_date->format('d M Y') }}</span>
                        <span class="font-medium text-emerald-600">${{ number_format($payment->amount, 2) }}</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">{{ str_replace('_', ' ', ucfirst($payment->payment_method)) }}</p>
                </div>
                @empty
                <div class="px-4 py-6 text-sm text-gray-400 text-center">{{ __('app.payments.no_data') }}</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
</x-app-layout>

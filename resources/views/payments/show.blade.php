<x-app-layout>
@section('title', __('app.payments.receipt'))
<div class="max-w-lg mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-800">{{ __('app.payments.receipt') }}</h2>
        <div class="flex items-center gap-2">
            <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700 font-medium">{{ __('app.invoices.status_paid') }}</span>
            @if($payment->invoice)
            <a href="{{ route('invoices.print', $payment->invoice) }}?noprint=1" target="_blank"
               class="px-3 py-1.5 border border-gray-700 text-gray-700 rounded-lg text-sm hover:bg-gray-50">
                <i class="fa fa-print mr-1"></i>{{ __('app.common.print') }}
            </a>
            @endif
            <a href="{{ route('payments.edit', $payment) }}" class="px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg text-sm hover:bg-blue-50">
                <i class="fa fa-edit mr-1"></i>{{ __('app.common.edit') }}
            </a>
            <a href="{{ route('payments.index') }}" class="px-3 py-1.5 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50">{{ __('app.common.back') }}</a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <dl class="space-y-3 text-sm divide-y divide-gray-100">
            <div class="flex py-2"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.common.tenant') }}</dt><dd class="font-medium text-gray-800">{{ optional(optional($payment->contract)->tenant)->name ?? '—' }}</dd></div>
            <div class="flex py-2"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.common.room') }}</dt><dd class="text-gray-800">{{ optional(optional(optional($payment->contract)->room)->building)->name ?? '' }} – {{ __('app.common.room') }} {{ optional(optional($payment->contract)->room)->room_number ?? '' }}</dd></div>
            <div class="flex py-2"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.invoices.title') }}</dt>
                <dd>
                    @if($payment->invoice)
                    <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-blue-600 hover:underline">{{ $payment->invoice->invoice_number }}</a>
                    @else —
                    @endif
                </dd>
            </div>
            <div class="flex py-2"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.invoices.amount') }}</dt><dd class="text-2xl font-bold text-emerald-600">${{ number_format($payment->amount, 2) }}</dd></div>
            <div class="flex py-2"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.payments.date') }}</dt><dd class="text-gray-800">{{ $payment->payment_date->format('d F Y') }}</dd></div>
            <div class="flex py-2"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.payments.method') }}</dt><dd class="text-gray-800">{{ __('app.payments.method_'.$payment->payment_method) }}</dd></div>
            <div class="flex py-2"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.payments.reference') }}</dt><dd class="text-gray-800">{{ $payment->reference_number ?? '—' }}</dd></div>
            <div class="flex py-2"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.payments.received_by') }}</dt><dd class="text-gray-800">{{ optional($payment->receiver)->name ?? '—' }}</dd></div>
            @if($payment->notes)
            <div class="flex py-2"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.tenants.notes') }}</dt><dd class="text-gray-800">{{ $payment->notes }}</dd></div>
            @endif
        </dl>
    </div>
</div>
</x-app-layout>

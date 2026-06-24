<x-app-layout>
@section('title', $contract->contract_number)
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('contracts.index') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>{{ __('app.contracts.title') }}</a>
            <h2 class="text-lg font-semibold text-gray-800 mt-1">{{ $contract->contract_number }}</h2>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('invoices.create', ['contract_id' => $contract->id]) }}" class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
                <i class="fa fa-plus mr-1"></i>{{ __('app.invoices.add') }}
            </a>
            <a href="{{ route('contracts.edit', $contract) }}" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                <i class="fa fa-edit mr-1"></i>{{ __('app.common.edit') }}
            </a>
            <form action="{{ route('contracts.destroy', $contract) }}" method="POST" onsubmit="return confirm('{{ __('app.common.confirm_delete') }}')">
                @csrf @method('DELETE')
                <button class="px-3 py-2 border border-red-500 text-red-600 rounded-lg text-sm font-medium hover:bg-red-50">
                    <i class="fa fa-trash mr-1"></i>{{ __('app.common.delete') }}
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3"><i class="fa fa-file-contract text-blue-500 mr-2"></i>{{ __('app.contracts.details') }}</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.common.tenant') }}</dt>
                    <dd><a href="{{ route('tenants.show', $contract->tenant) }}" class="text-blue-600 hover:underline font-medium">{{ $contract->tenant->name }}</a></dd>
                </div>
                <div class="flex"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.common.room') }}</dt>
                    <dd>{{ optional(optional($contract->room)->building)->name ?? '' }} – {{ __('app.common.room') }} {{ optional($contract->room)->room_number ?? '—' }}</dd>
                </div>
                <div class="flex"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.rooms.type') }}</dt>
                    <dd>{{ optional(optional($contract->room)->roomType)->name ?? '—' }}</dd>
                </div>
                <div class="flex"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.contracts.start_date') }}</dt><dd>{{ $contract->start_date->format('d M Y') }}</dd></div>
                <div class="flex"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.contracts.end_date') }}</dt><dd>{{ $contract->end_date->format('d M Y') }}</dd></div>
                <div class="flex items-center"><dt class="w-36 text-gray-500 flex-shrink-0">{{ __('app.common.status') }}</dt>
                    <dd>
                        @php $sc=['active'=>'bg-green-100 text-green-700','pending'=>'bg-yellow-100 text-yellow-700','expired'=>'bg-gray-100 text-gray-600','terminated'=>'bg-red-100 text-red-700'] @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $sc[$contract->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.contracts.status_'.$contract->status) }}</span>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3"><i class="fa fa-dollar-sign text-emerald-500 mr-2"></i>{{ __('app.contracts.financial_summary') }}</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex"><dt class="w-40 text-gray-500 flex-shrink-0">{{ __('app.contracts.monthly_rent') }}</dt><dd class="text-xl font-bold text-emerald-600">${{ number_format($contract->monthly_rent) }}</dd></div>
                <div class="flex"><dt class="w-40 text-gray-500 flex-shrink-0">{{ __('app.contracts.deposit') }}</dt><dd>${{ number_format($contract->deposit_amount) }}</dd></div>
                <div class="flex"><dt class="w-40 text-gray-500 flex-shrink-0">{{ __('app.contracts.deposit_paid') }}</dt><dd>{{ $contract->deposit_paid_at ? $contract->deposit_paid_at->format('d M Y') : __('app.contracts.not_paid') }}</dd></div>
                <div class="flex"><dt class="w-40 text-gray-500 flex-shrink-0">{{ __('app.contracts.water_rate') }}</dt><dd>{{ $contract->water_rate_per_unit ? '$'.$contract->water_rate_per_unit.'/unit' : __('app.common.default') }}</dd></div>
                <div class="flex"><dt class="w-40 text-gray-500 flex-shrink-0">{{ __('app.contracts.electricity_rate') }}</dt><dd>{{ $contract->electricity_rate_per_unit ? '$'.$contract->electricity_rate_per_unit.'/unit' : __('app.common.default') }}</dd></div>
                <div class="flex"><dt class="w-40 text-gray-500 flex-shrink-0">{{ __('app.contracts.outstanding') }}</dt><dd class="font-bold text-red-600">${{ number_format($contract->outstanding_balance, 2) }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700"><i class="fa fa-file-invoice text-sky-500 mr-2"></i>{{ __('app.nav.invoices') }}</h3>
            <a href="{{ route('invoices.create', ['contract_id' => $contract->id]) }}" class="text-xs px-3 py-1.5 border border-emerald-500 text-emerald-600 rounded-lg hover:bg-emerald-50">
                <i class="fa fa-plus mr-1"></i>{{ __('app.invoices.add') }}
            </a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.invoices.number') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.month') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.invoices.total') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.invoices.paid') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.invoices.balance') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($contract->invoices as $invoice)
                @php $isc=['paid'=>'bg-green-100 text-green-700','partial'=>'bg-yellow-100 text-yellow-700','cancelled'=>'bg-gray-100 text-gray-600','unpaid'=>'bg-red-100 text-red-700'] @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:underline">{{ $invoice->invoice_number }}</a></td>
                    <td class="px-4 py-3">{{ $invoice->invoice_month->format('M Y') }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($invoice->total_amount, 2) }}</td>
                    <td class="px-4 py-3 text-right text-emerald-600">${{ number_format($invoice->paid_amount, 2) }}</td>
                    <td class="px-4 py-3 text-right text-red-600">${{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}</td>
                    <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded-full text-xs {{ $isc[$invoice->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.invoices.status_'.$invoice->status) }}</span></td>
                    <td class="px-4 py-3 text-center">
                        @if($invoice->status !== 'paid')
                        <a href="{{ route('payments.create', ['invoice_id' => $invoice->id]) }}" class="text-xs px-2 py-1 border border-emerald-500 text-emerald-600 rounded hover:bg-emerald-50">{{ __('app.payments.pay') }}</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-gray-400">{{ __('app.invoices.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>

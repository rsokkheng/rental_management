<x-app-layout>
@section('title', __('app.dashboard.title'))

{{-- Stat cards --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    <div class="bg-blue-600 text-white rounded-xl p-5 shadow-sm">
        <p class="text-blue-200 text-xs font-medium uppercase tracking-wide mb-1">{{ __('app.dashboard.total_rooms') }}</p>
        <p class="text-3xl font-bold">{{ $stats['total_rooms'] }}</p>
        <div class="flex gap-3 mt-2 text-xs">
            <span class="bg-white bg-opacity-20 rounded-full px-2 py-0.5"><i class="fa fa-circle-check mr-1"></i>{{ $stats['available_rooms'] }} {{ __('app.dashboard.available') }}</span>
            <span class="bg-white bg-opacity-20 rounded-full px-2 py-0.5"><i class="fa fa-circle-xmark mr-1"></i>{{ $stats['occupied_rooms'] }} {{ __('app.dashboard.occupied') }}</span>
        </div>
        <a href="{{ route('rooms.index') }}" class="block mt-3 text-blue-200 text-xs hover:text-white">{{ __('app.nav.rooms') }} <i class="fa fa-arrow-right ml-1"></i></a>
    </div>

    <div class="bg-emerald-600 text-white rounded-xl p-5 shadow-sm">
        <p class="text-emerald-200 text-xs font-medium uppercase tracking-wide mb-1">{{ __('app.dashboard.monthly_income') }}</p>
        <p class="text-3xl font-bold">${{ number_format($stats['monthly_revenue'], 0) }}</p>
        <p class="text-emerald-200 text-xs mt-2">{{ now()->format('F Y') }}</p>
        <a href="{{ route('payments.index') }}" class="block mt-3 text-emerald-200 text-xs hover:text-white">{{ __('app.nav.payments') }} <i class="fa fa-arrow-right ml-1"></i></a>
    </div>

    <div class="bg-amber-500 text-white rounded-xl p-5 shadow-sm">
        <p class="text-amber-100 text-xs font-medium uppercase tracking-wide mb-1">{{ __('app.contracts.outstanding') }}</p>
        <p class="text-3xl font-bold">${{ number_format($stats['outstanding_balance'], 0) }}</p>
        <p class="text-amber-100 text-xs mt-2">{{ $stats['unpaid_invoices'] }} {{ __('app.dashboard.unpaid_invoices') }}</p>
        <a href="{{ route('reports.unpaid-invoices') }}" class="block mt-3 text-amber-100 text-xs hover:text-white">{{ __('app.reports.unpaid_invoices') }} <i class="fa fa-arrow-right ml-1"></i></a>
    </div>

    <div class="bg-sky-500 text-white rounded-xl p-5 shadow-sm">
        <p class="text-sky-100 text-xs font-medium uppercase tracking-wide mb-1">{{ __('app.nav.tenants') }}</p>
        <p class="text-3xl font-bold">{{ $stats['total_tenants'] }}</p>
        <p class="text-sky-100 text-xs mt-2">{{ $stats['active_contracts'] }} {{ __('app.dashboard.active_contracts') }}</p>
        <a href="{{ route('tenants.index') }}" class="block mt-3 text-sky-100 text-xs hover:text-white">{{ __('app.nav.tenants') }} <i class="fa fa-arrow-right ml-1"></i></a>
    </div>
</div>

{{-- Room status mini-cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
    @foreach([
        ['available',   __('app.rooms.available'),   'text-emerald-600 bg-emerald-50', 'fa-check-circle',  $stats['available_rooms']],
        ['occupied',    __('app.rooms.occupied'),    'text-blue-600 bg-blue-50',       'fa-users',         $stats['occupied_rooms']],
        ['maintenance', __('app.rooms.maintenance'), 'text-amber-600 bg-amber-50',     'fa-wrench',        $stats['maintenance_rooms']],
        ['inactive',    __('app.rooms.inactive'),    'text-gray-500 bg-gray-50',       'fa-ban',           0],
    ] as [$key, $label, $colors, $icon, $count])
    <a href="{{ route('rooms.index', ['status' => $key]) }}" class="bg-white rounded-xl shadow-sm p-4 flex items-center gap-3 hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-full {{ $colors }} flex items-center justify-center">
            <i class="fa {{ $icon }}"></i>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-800">{{ $count }}</p>
            <p class="text-xs text-gray-500">{{ $label }}</p>
        </div>
    </a>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

    {{-- Recent Contracts --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800"><i class="fa fa-file-contract text-blue-500 mr-2"></i>{{ __('app.dashboard.recent_contracts') }}</h3>
            <a href="{{ route('contracts.index') }}" class="text-xs text-blue-600 hover:text-blue-700 font-medium">{{ __('app.common.view') }}</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentContracts as $contract)
            <div class="flex items-center justify-between px-5 py-3">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $contract->tenant->name ?? '—' }}</p>
                    <p class="text-xs text-gray-500">{{ $contract->room->building->name ?? '' }} · {{ __('app.common.room') }} {{ $contract->room->room_number ?? '' }}</p>
                </div>
                <div class="text-right">
                    @php $sc = ['active'=>'bg-green-100 text-green-700','pending'=>'bg-yellow-100 text-yellow-700','expired'=>'bg-gray-100 text-gray-600','terminated'=>'bg-red-100 text-red-700'] @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $sc[$contract->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.contracts.status_'.$contract->status) }}</span>
                    <p class="text-xs text-gray-400 mt-1">${{ number_format($contract->monthly_rent) }}/mo</p>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-400 py-8 text-sm"><i class="fa fa-inbox text-2xl mb-2 block"></i>{{ __('app.dashboard.no_contracts') }}</div>
            @endforelse
        </div>
    </div>

    {{-- Recent Payments --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800"><i class="fa fa-credit-card text-emerald-500 mr-2"></i>{{ __('app.dashboard.recent_payments') }}</h3>
            <a href="{{ route('payments.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">{{ __('app.common.view') }}</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentPayments as $payment)
            <div class="flex items-center justify-between px-5 py-3">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $payment->contract->tenant->name ?? '—' }}</p>
                    <p class="text-xs text-gray-500">{{ $payment->payment_date->format('d M Y') }} · {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
                </div>
                <span class="text-sm font-bold text-emerald-600">${{ number_format($payment->amount, 2) }}</span>
            </div>
            @empty
            <div class="text-center text-gray-400 py-8 text-sm"><i class="fa fa-inbox text-2xl mb-2 block"></i>{{ __('app.dashboard.no_payments') }}</div>
            @endforelse
        </div>
    </div>

    {{-- Unpaid Invoices --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800"><i class="fa fa-exclamation-circle text-amber-500 mr-2"></i>{{ __('app.dashboard.unpaid_invoices') }}</h3>
            <a href="{{ route('reports.unpaid-invoices') }}" class="text-xs text-amber-600 hover:text-amber-700 font-medium">{{ __('app.common.view') }}</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($unpaidInvoices as $invoice)
            @php $overdue = $invoice->due_date->isPast() @endphp
            <div class="flex items-center justify-between px-5 py-3 {{ $overdue ? 'bg-red-50' : '' }}">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $invoice->invoice_number }}</p>
                    <p class="text-xs text-gray-500">{{ $invoice->contract->tenant->name ?? '—' }} · {{ $invoice->due_date->format('d M Y') }}</p>
                </div>
                <div class="text-right">
                    <span class="text-sm font-bold text-red-600">${{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}</span>
                    @if($overdue)<br><span class="px-1.5 py-0.5 rounded text-xs bg-red-100 text-red-700 mt-1 inline-block">{{ __('app.common.overdue') }}</span>@endif
                </div>
            </div>
            @empty
            <div class="text-center text-gray-400 py-8 text-sm"><i class="fa fa-check-circle text-emerald-400 text-2xl mb-2 block"></i>{{ __('app.dashboard.no_invoices') }}</div>
            @endforelse
        </div>
    </div>

    {{-- Pending Maintenance --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800"><i class="fa fa-wrench text-red-500 mr-2"></i>{{ __('app.dashboard.pending_maintenance') }}</h3>
            <a href="{{ route('maintenance.index') }}" class="text-xs text-red-600 hover:text-red-700 font-medium">{{ __('app.common.view') }}</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($pendingMaintenance as $request)
            @php $pc = ['low'=>'bg-gray-100 text-gray-600','medium'=>'bg-sky-100 text-sky-700','high'=>'bg-amber-100 text-amber-700','urgent'=>'bg-red-100 text-red-700'] @endphp
            <div class="flex items-center justify-between px-5 py-3">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $request->title }}</p>
                    <p class="text-xs text-gray-500">{{ $request->room->building->name ?? '' }} · {{ __('app.common.room') }} {{ $request->room->room_number ?? '' }}</p>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs {{ $pc[$request->priority] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.maintenance.priority_'.$request->priority) }}</span>
            </div>
            @empty
            <div class="text-center text-gray-400 py-8 text-sm"><i class="fa fa-thumbs-up text-emerald-400 text-2xl mb-2 block"></i>{{ __('app.dashboard.no_maintenance') }}</div>
            @endforelse
        </div>
    </div>

</div>
</x-app-layout>

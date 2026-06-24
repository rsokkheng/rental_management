<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invoice->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            @page { margin: 1cm; size: A4; }
        }
        body { font-family: 'Segoe UI', sans-serif; background: #f3f4f6; }
        @media screen { .invoice-wrap { max-width: 720px; margin: 2rem auto; } }
    </style>
</head>
<body class="bg-gray-100">

{{-- Toolbar (screen only) --}}
<div class="no-print bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between sticky top-0 z-10 shadow-sm">
    <a href="{{ route('invoices.show', $invoice) }}" class="text-sm text-gray-500 hover:text-gray-700">
        ← Back to Invoice
    </a>
    <button onclick="window.print()" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700">
        🖨 Print / Save as PDF
    </button>
</div>

@php
    $tenant   = optional(optional($invoice->contract)->tenant);
    $room     = optional(optional($invoice->contract)->room);
    $building = optional($room->building);
    $isc = ['paid' => '#16a34a', 'partial' => '#d97706', 'unpaid' => '#dc2626', 'cancelled' => '#6b7280'];
    $statusColor = $isc[$invoice->status] ?? '#6b7280';
@endphp

<div class="invoice-wrap p-6">
<div class="bg-white rounded-xl shadow-md overflow-hidden">

    {{-- Header --}}
    <div class="bg-blue-700 text-white px-8 py-6 flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-wide">INVOICE</h1>
            <p class="text-blue-200 text-sm mt-0.5">{{ $invoice->invoice_number }}</p>
        </div>
        <div class="text-right text-sm text-blue-100">
            <p class="font-semibold text-white text-base">{{ config('app.name', 'Rental Management') }}</p>
            <p class="mt-1">{{ __('app.invoices.invoice_date') }}: {{ $invoice->created_at->format('d M Y') }}</p>
            <p>{{ __('app.invoices.due_date') }}: {{ $invoice->due_date->format('d M Y') }}</p>
            <p class="mt-2 text-xs">
                {{ $invoice->invoice_month->format('F Y') }}
            </p>
        </div>
    </div>

    <div class="px-8 py-6">

        {{-- Billed To + Status --}}
        <div class="flex items-start justify-between mb-6">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Billed To</p>
                <p class="font-bold text-gray-800 text-base">{{ $tenant->name ?? '—' }}</p>
                @if($tenant->phone)
                <p class="text-sm text-gray-500">{{ $tenant->phone }}</p>
                @endif
                @if($tenant->email)
                <p class="text-sm text-gray-500">{{ $tenant->email }}</p>
                @endif
            </div>
            <div class="text-right">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Room</p>
                <p class="font-bold text-gray-800">{{ $room->room_number ?? '—' }}</p>
                @if($building->name)
                <p class="text-sm text-gray-500">{{ $building->name }}</p>
                @endif
                <div class="mt-3 inline-block px-3 py-1 rounded-full text-xs font-bold text-white"
                     style="background-color: {{ $statusColor }}">
                    {{ strtoupper(__('app.invoices.status_'.$invoice->status)) }}
                </div>
            </div>
        </div>

        {{-- Line Items --}}
        <table class="w-full text-sm mb-6">
            <thead>
                <tr class="bg-gray-50 border-y border-gray-200">
                    <th class="py-2.5 px-3 text-left font-semibold text-gray-600">{{ __('app.common.description') }}</th>
                    <th class="py-2.5 px-3 text-right font-semibold text-gray-600">{{ __('app.invoices.amount') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr class="border-b border-gray-100">
                    <td class="py-2.5 px-3 text-gray-700">{{ $item->description }}</td>
                    <td class="py-2.5 px-3 text-right {{ $item->amount < 0 ? 'text-emerald-600' : 'text-gray-800' }}">
                        {{ $item->amount < 0 ? '-' : '' }}${{ number_format(abs($item->amount), 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totals --}}
        <div class="flex justify-end mb-6">
            <div class="w-64">
                <div class="flex justify-between py-1.5 text-sm text-gray-600">
                    <span>{{ __('app.invoices.total') }}</span>
                    <span class="font-semibold text-gray-800">${{ number_format($invoice->total_amount, 2) }}</span>
                </div>
                @if($invoice->paid_amount > 0)
                <div class="flex justify-between py-1.5 text-sm text-emerald-600">
                    <span>{{ __('app.invoices.paid') }}</span>
                    <span>-${{ number_format($invoice->paid_amount, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between py-2 border-t-2 border-gray-800 mt-1">
                    <span class="font-bold text-gray-800">{{ __('app.invoices.balance') }}</span>
                    <span class="font-bold text-lg {{ $invoice->remaining_amount > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                        ${{ number_format($invoice->remaining_amount, 2) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Payment History --}}
        @if($invoice->payments->isNotEmpty())
        <div class="border-t border-gray-100 pt-4 mb-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">{{ __('app.payments.history') }}</p>
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-y border-gray-200">
                        <th class="py-2 px-3 text-left font-medium text-gray-500">{{ __('app.common.date') }}</th>
                        <th class="py-2 px-3 text-left font-medium text-gray-500">{{ __('app.payments.method') }}</th>
                        <th class="py-2 px-3 text-left font-medium text-gray-500">{{ __('app.payments.reference') }}</th>
                        <th class="py-2 px-3 text-right font-medium text-gray-500">{{ __('app.invoices.amount') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->payments as $p)
                    <tr class="border-b border-gray-100">
                        <td class="py-2 px-3 text-gray-600">{{ $p->payment_date->format('d M Y') }}</td>
                        <td class="py-2 px-3 text-gray-600">{{ str_replace('_', ' ', ucfirst($p->payment_method)) }}</td>
                        <td class="py-2 px-3 text-gray-400 text-xs">{{ $p->reference_number ?? '—' }}</td>
                        <td class="py-2 px-3 text-right text-emerald-600 font-medium">${{ number_format($p->amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Notes --}}
        @if($invoice->notes)
        <div class="border-t border-gray-100 pt-4 text-sm text-gray-500 italic">
            <span class="font-semibold not-italic text-gray-600">{{ __('app.tenants.notes') }}:</span> {{ $invoice->notes }}
        </div>
        @endif

        {{-- Footer --}}
        <div class="border-t border-gray-100 mt-6 pt-4 text-center text-xs text-gray-400">
            <p>{{ config('app.name', 'Rental Management') }} &mdash; {{ __('app.invoices.invoice') }} {{ $invoice->invoice_number }}</p>
            <p class="mt-0.5">Generated on {{ now()->format('d M Y, H:i') }}</p>
        </div>

    </div>
</div>
</div>

<script>
    // Auto-open print dialog when the page loads (can be disabled by adding ?noprint=1)
    const params = new URLSearchParams(window.location.search);
    if (!params.has('noprint')) {
        window.addEventListener('load', () => window.print());
    }
</script>
</body>
</html>

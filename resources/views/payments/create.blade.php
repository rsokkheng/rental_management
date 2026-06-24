<x-app-layout>
@section('title', __('app.payments.record'))
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-800">{{ __('app.payments.record') }}</h2>
        <a href="{{ route('payments.index') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>{{ __('app.common.back') }}</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('payments.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.title') }} <span class="text-red-500">*</span></label>
                    <select name="invoice_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('invoice_id') border-red-400 @enderror">
                        <option value="">{{ __('app.common.select') }}</option>
                        @foreach($invoices as $inv)
                        <option value="{{ $inv->id }}" {{ old('invoice_id', request('invoice_id'))==$inv->id?'selected':'' }}>
                            {{ $inv->invoice_number }} — {{ optional(optional($inv->contract)->tenant)->name }} — {{ __('app.invoices.balance') }}: ${{ number_format($inv->total_amount - $inv->paid_amount, 2) }}
                        </option>
                        @endforeach
                    </select>
                    @error('invoice_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                @if($selectedInvoice)
                <div class="bg-sky-50 border border-sky-200 rounded-xl p-4 text-sm text-sky-800">
                    <strong>{{ $selectedInvoice->invoice_number }}</strong> — {{ optional(optional($selectedInvoice->contract)->tenant)->name }}<br>
                    {{ __('app.invoices.total') }}: ${{ number_format($selectedInvoice->total_amount, 2) }} &nbsp;|&nbsp;
                    {{ __('app.invoices.paid') }}: ${{ number_format($selectedInvoice->paid_amount, 2) }} &nbsp;|&nbsp;
                    {{ __('app.invoices.balance') }}: <strong>${{ number_format($selectedInvoice->remaining_amount, 2) }}</strong>
                </div>
                @endif

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.amount') }} <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                            <input type="number" name="amount" value="{{ old('amount', optional($selectedInvoice)->remaining_amount) }}" step="0.01" min="0.01" required
                                   class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.payments.date') }} <span class="text-red-500">*</span></label>
                        <input type="date" name="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.payments.method') }} <span class="text-red-500">*</span></label>
                        <select name="payment_method" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach(['cash','bank_transfer','online','check'] as $val)
                            <option value="{{ $val }}" {{ old('payment_method','cash')===$val?'selected':'' }}>{{ __('app.payments.method_'.$val) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.payments.reference') }}</label>
                        <input type="text" name="reference_number" value="{{ old('reference_number') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.tenants.notes') }}</label>
                    <textarea name="notes" rows="2"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
                    <i class="fa fa-save mr-1"></i>{{ __('app.payments.record') }}
                </button>
                <a href="{{ route('payments.index') }}" class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">{{ __('app.common.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>

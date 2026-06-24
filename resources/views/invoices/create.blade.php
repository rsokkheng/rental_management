<x-app-layout>
@section('title', __('app.invoices.add'))
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-800">{{ __('app.invoices.add') }}</h2>
        <a href="{{ route('invoices.index') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>{{ __('app.common.back') }}</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 md:col-span-1" style="grid-column:span 2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.nav.contracts') }} <span class="text-red-500">*</span></label>
                    <select name="contract_id" id="contractSelect" required class="@error('contract_id') border-red-400 @enderror">
                        <option value="">{{ __('app.invoices.select_contract') }}</option>
                        @foreach($contracts as $c)
                        <option value="{{ $c->id }}"
                            data-rent="{{ $c->monthly_rent }}"
                            data-water="{{ $c->latest_water_charge }}"
                            data-electricity="{{ $c->latest_electricity_charge }}"
                            data-service-fee="{{ $c->service_fee_total }}"
                            data-prev-balance="{{ $c->outstanding_balance }}"
                            data-month-status="{{ $c->this_month_invoice_status }}"
                            data-search="{{ optional($c->tenant)->name }} {{ optional($c->room)->room_number }} {{ optional($c->tenant)->phone }}"
                            {{ old('contract_id', request('contract_id'))==$c->id?'selected':'' }}>
                            {{ optional($c->tenant)->name }} — {{ __('app.common.room') }} {{ optional($c->room)->room_number }}{{ $c->this_month_invoice_status === 'paid' ? ' ✓ Paid' : ($c->this_month_invoice_status ? ' ['.ucfirst($c->this_month_invoice_status).']' : '') }}
                        </option>
                        @endforeach
                    </select>
                    @error('contract_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <div id="paidWarning" class="hidden mt-2 flex items-center gap-2 px-3 py-2 bg-green-50 border border-green-300 rounded-lg text-sm text-green-700">
                        <i class="fa fa-circle-check"></i>
                        <span id="paidWarningText"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.month') }} <span class="text-red-500">*</span></label>
                    <input type="month" name="invoice_month" value="{{ old('invoice_month', now()->format('Y-m')) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.due_date') }} <span class="text-red-500">*</span></label>
                    <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(15)->format('Y-m-d')) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-gray-100">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4">{{ __('app.invoices.billing_items') }}</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.room_rent') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                            <input type="number" name="rent_amount" id="rent" value="{{ old('rent_amount', 0) }}" step="0.01" min="0" required
                                   class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 calc-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.water_charges') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                            <input type="number" name="water_amount" id="water" value="{{ old('water_amount', 0) }}" step="0.01" min="0"
                                   class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 calc-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.electricity_charges') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                            <input type="number" name="electricity_amount" id="electricity" value="{{ old('electricity_amount', 0) }}" step="0.01" min="0"
                                   class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 calc-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.service_fees') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                            <input type="number" name="service_fee_amount" id="serviceFee" value="{{ old('service_fee_amount', 0) }}" step="0.01" min="0"
                                   class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 calc-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.discount') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                            <input type="number" name="discount_amount" id="discount" value="{{ old('discount_amount', 0) }}" step="0.01" min="0"
                                   class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 calc-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.invoices.previous_balance') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                            <input type="number" name="previous_balance" id="prevBalance" value="{{ old('previous_balance', 0) }}" step="0.01" min="0"
                                   class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 calc-input">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 bg-blue-50 border border-blue-200 rounded-xl px-5 py-3 flex items-center justify-between">
                <span class="text-sm font-semibold text-blue-800">{{ __('app.invoices.total') }}</span>
                <span class="text-2xl font-bold text-blue-700" id="totalDisplay">$0.00</span>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.tenants.notes') }}</label>
                <textarea name="notes" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <i class="fa fa-save mr-1"></i>{{ __('app.invoices.create') }}
                </button>
                <a href="{{ route('invoices.index') }}" class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">{{ __('app.common.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.min.css">
<style>
.ts-wrapper.single .ts-control { border-radius: 0.5rem; border-color: #d1d5db; padding: 0.375rem 0.75rem; font-size: 0.875rem; }
.ts-wrapper.single .ts-control:focus-within { border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,.25); }
.ts-dropdown { border-radius: 0.5rem; border-color: #d1d5db; font-size: 0.875rem; }
.ts-dropdown .option { padding: 0.5rem 0.75rem; }
.ts-dropdown .option.active { background: #eff6ff; color: #1d4ed8; }
.ts-dropdown .option[data-month-status="paid"] .opt-badge { background:#dcfce7; color:#15803d; }
.ts-dropdown .option[data-month-status="partial"] .opt-badge { background:#fef9c3; color:#a16207; }
</style>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
// Build options array with data-search (name + room + phone) for Tom Select
const tsOptions = [];
document.querySelectorAll('#contractSelect option[value]').forEach(opt => {
    if (!opt.value) return;
    tsOptions.push({
        value: opt.value,
        text:  opt.textContent.trim(),
        search: opt.getAttribute('data-search') || '',
        monthStatus: opt.getAttribute('data-month-status') || '',
    });
});

const ts = new TomSelect('#contractSelect', {
    options: tsOptions,
    items: [document.getElementById('contractSelect').value].filter(Boolean),
    placeholder: '{{ __("app.invoices.select_contract") }}',
    searchField: ['text', 'search'],
    maxOptions: null,
    render: {
        option: function(data, escape) {
            const badge = data.monthStatus === 'paid'
                ? `<span class="opt-badge px-1.5 py-0.5 rounded text-xs font-semibold">✓ Paid</span>`
                : data.monthStatus === 'partial'
                ? `<span class="opt-badge px-1.5 py-0.5 rounded text-xs font-semibold">Partial</span>`
                : '';
            return `<div data-month-status="${escape(data.monthStatus)}" class="flex items-center justify-between gap-2"><span>${escape(data.text)}</span>${badge}</div>`;
        }
    },
});

function calcTotal() {
    const get = id => parseFloat(document.getElementById(id).value) || 0;
    const total = get('rent') + get('water') + get('electricity') + get('serviceFee') - get('discount') + get('prevBalance');
    document.getElementById('totalDisplay').textContent = '$' + total.toFixed(2);
}
document.querySelectorAll('.calc-input').forEach(el => el.addEventListener('input', calcTotal));

const paidWarning    = document.getElementById('paidWarning');
const paidWarningText= document.getElementById('paidWarningText');

function onContractChange(value) {
    const selectEl = document.getElementById('contractSelect');
    const selected = selectEl.querySelector(`option[value="${value}"]`);
    if (!selected || !value) { paidWarning.classList.add('hidden'); return; }

    const rent        = parseFloat(selected.getAttribute('data-rent'))         || 0;
    const water       = parseFloat(selected.getAttribute('data-water'))        || 0;
    const electricity = parseFloat(selected.getAttribute('data-electricity'))  || 0;
    const serviceFee  = parseFloat(selected.getAttribute('data-service-fee'))  || 0;
    const prevBalance = parseFloat(selected.getAttribute('data-prev-balance')) || 0;
    const monthStatus = selected.getAttribute('data-month-status') || '';

    if (monthStatus === 'paid') {
        paidWarningText.textContent = selected.text.trim() + ' — {{ __("app.invoices.already_paid_short") }}';
        paidWarning.classList.remove('hidden');
    } else {
        paidWarning.classList.add('hidden');
    }

    document.getElementById('rent').value = rent.toFixed(2);
    if (water > 0)       document.getElementById('water').value       = water.toFixed(2);
    if (electricity > 0) document.getElementById('electricity').value = electricity.toFixed(2);
    if (serviceFee > 0)  document.getElementById('serviceFee').value  = serviceFee.toFixed(2);
    document.getElementById('prevBalance').value = prevBalance.toFixed(2);
    calcTotal();
}

// Tom Select fires native 'change' on the underlying <select>
document.getElementById('contractSelect').addEventListener('change', function() {
    onContractChange(this.value);
});

calcTotal();
</script>
@endpush
</x-app-layout>

<x-app-layout>
@section('title', __('app.contracts.add'))
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-800">{{ __('app.contracts.add') }}</h2>
        <a href="{{ route('contracts.index') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>{{ __('app.common.back') }}</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('contracts.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.common.tenant') }} <span class="text-red-500">*</span></label>
                    <select name="tenant_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tenant_id') border-red-400 @enderror">
                        <option value="">{{ __('app.common.select') }}</option>
                        @foreach($tenants as $t)
                        <option value="{{ $t->id }}" {{ old('tenant_id', request('tenant_id'))==$t->id?'selected':'' }}>{{ $t->name }} — {{ $t->phone }}</option>
                        @endforeach
                    </select>
                    @error('tenant_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.contracts.available_room') }} <span class="text-red-500">*</span></label>
                    <select name="room_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('room_id') border-red-400 @enderror">
                        <option value="">{{ __('app.common.select') }}</option>
                        @foreach($rooms as $r)
                        <option value="{{ $r->id }}" {{ old('room_id', request('room_id'))==$r->id?'selected':'' }}>{{ optional($r->building)->name ?? '' }} – {{ __('app.common.room') }} {{ $r->room_number }} (${{ number_format($r->price_per_month) }}/mo)</option>
                        @endforeach
                    </select>
                    @error('room_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.contracts.start_date') }} <span class="text-red-500">*</span></label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.contracts.end_date') }} <span class="text-red-500">*</span></label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.contracts.monthly_rent') }} <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                        <input type="number" name="monthly_rent" value="{{ old('monthly_rent') }}" step="0.01" min="0" required
                               class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.contracts.deposit') }} <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                        <input type="number" name="deposit_amount" value="{{ old('deposit_amount', 0) }}" step="0.01" min="0" required
                               class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.contracts.water_rate') }}</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                        <input type="number" name="water_rate_per_unit" value="{{ old('water_rate_per_unit') }}" step="0.0001" min="0"
                               class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.contracts.electricity_rate') }}</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">$</span>
                        <input type="number" name="electricity_rate_per_unit" value="{{ old('electricity_rate_per_unit') }}" step="0.0001" min="0"
                               class="w-full pl-6 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.common.status') }} <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach(['pending','active','expired','terminated'] as $s)
                        <option value="{{ $s }}" {{ old('status','pending')===$s?'selected':'' }}>{{ __('app.contracts.status_'.$s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.tenants.notes') }}</label>
                    <textarea name="notes" rows="2"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <i class="fa fa-save mr-1"></i>{{ __('app.contracts.create') }}
                </button>
                <a href="{{ route('contracts.index') }}" class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">{{ __('app.common.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>

<x-app-layout>
@section('title', $tenant->name)
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('tenants.index') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>{{ __('app.tenants.title') }}</a>
            <h2 class="text-lg font-semibold text-gray-800 mt-1">{{ $tenant->name }}</h2>
            <p class="text-sm text-gray-500">{{ $tenant->occupation ?? '' }}{{ $tenant->occupation && $tenant->phone ? ' · ' : '' }}{{ $tenant->phone }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('tenants.edit', $tenant) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                <i class="fa fa-edit mr-1"></i>{{ __('app.common.edit') }}
            </a>
            <form action="{{ route('tenants.destroy', $tenant) }}" method="POST" onsubmit="return confirm('{{ __('app.common.confirm_delete') }}')">
                @csrf @method('DELETE')
                <button class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">
                    <i class="fa fa-trash mr-1"></i>{{ __('app.common.delete') }}
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3"><i class="fa fa-user text-blue-500 mr-2"></i>{{ __('app.tenants.personal_info') }}</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex"><dt class="w-32 text-gray-500 flex-shrink-0">{{ __('app.tenants.email') }}</dt><dd class="text-gray-800">{{ $tenant->email ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-gray-500 flex-shrink-0">{{ __('app.tenants.phone') }}</dt><dd class="text-gray-800">{{ $tenant->phone }}</dd></div>
                <div class="flex"><dt class="w-32 text-gray-500 flex-shrink-0">{{ __('app.tenants.gender') }}</dt><dd class="text-gray-800">{{ $tenant->gender ? __('app.tenants.gender_'.$tenant->gender) : '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-gray-500 flex-shrink-0">{{ __('app.tenants.dob') }}</dt><dd class="text-gray-800">{{ $tenant->date_of_birth ? $tenant->date_of_birth->format('d M Y') : '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-gray-500 flex-shrink-0">{{ __('app.tenants.id_type') }}</dt><dd class="text-gray-800">{{ $tenant->id_type ? __('app.tenants.id_type_'.$tenant->id_type) : '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-gray-500 flex-shrink-0">{{ __('app.tenants.id_number') }}</dt><dd class="text-gray-800">{{ $tenant->id_number ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-gray-500 flex-shrink-0">{{ __('app.buildings.address') }}</dt><dd class="text-gray-800">{{ $tenant->address ?? '—' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3"><i class="fa fa-phone text-emerald-500 mr-2"></i>{{ __('app.tenants.emergency_contact') }}</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex"><dt class="w-32 text-gray-500 flex-shrink-0">{{ __('app.tenants.name') }}</dt><dd class="text-gray-800">{{ $tenant->emergency_contact_name ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-gray-500 flex-shrink-0">{{ __('app.tenants.phone') }}</dt><dd class="text-gray-800">{{ $tenant->emergency_contact_phone ?? '—' }}</dd></div>
            </dl>
            @if($tenant->notes)
            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-500 mb-1">{{ __('app.tenants.notes') }}</p>
                <p class="text-sm text-gray-700">{{ $tenant->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700"><i class="fa fa-file-contract text-sky-500 mr-2"></i>{{ __('app.contracts.rental_history') }}</h3>
            <a href="{{ route('contracts.create', ['tenant_id' => $tenant->id]) }}" class="text-xs px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg hover:bg-blue-50">
                <i class="fa fa-plus mr-1"></i>{{ __('app.contracts.add') }}
            </a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.contracts.number') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.room') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.contracts.period') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.contracts.monthly_rent') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tenant->contracts as $contract)
                @php $sc=['active'=>'bg-green-100 text-green-700','pending'=>'bg-yellow-100 text-yellow-700','expired'=>'bg-gray-100 text-gray-600','terminated'=>'bg-red-100 text-red-700'] @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><a href="{{ route('contracts.show', $contract) }}" class="text-blue-600 hover:underline">{{ $contract->contract_number }}</a></td>
                    <td class="px-4 py-3">{{ optional(optional($contract->room)->building)->name ?? '' }} – {{ __('app.common.room') }} {{ optional($contract->room)->room_number ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $contract->start_date->format('d M Y') }} – {{ $contract->end_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($contract->monthly_rent) }}</td>
                    <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded-full text-xs {{ $sc[$contract->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.contracts.status_'.$contract->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">{{ __('app.contracts.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>

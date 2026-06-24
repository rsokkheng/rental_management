<x-app-layout>
@section('title', __('app.contracts.title'))
<div class="space-y-4">
    <div class="bg-white rounded-xl shadow-sm p-4">
        <form class="flex flex-wrap gap-3 items-end" method="GET">
            <div class="flex-1 min-w-48">
                <label class="block text-xs text-gray-500 mb-1">{{ __('app.common.search') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('app.contracts.search_placeholder') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">{{ __('app.common.status') }}</label>
                <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">{{ __('app.common.all') }}</option>
                    @foreach(['pending','active','expired','terminated'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ __('app.contracts.status_'.$s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm font-medium hover:bg-gray-900">
                    <i class="fa fa-search mr-1"></i>{{ __('app.common.filter') }}
                </button>
                <a href="{{ route('contracts.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50">{{ __('app.common.reset') }}</a>
            </div>
            <div class="ml-auto">
                <a href="{{ route('contracts.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <i class="fa fa-plus mr-1"></i>{{ __('app.contracts.add') }}
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.contracts.number') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.tenant') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.room') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.contracts.period') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.contracts.monthly_rent') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($contracts as $contract)
                @php $sc=['active'=>'bg-green-100 text-green-700','pending'=>'bg-yellow-100 text-yellow-700','expired'=>'bg-gray-100 text-gray-600','terminated'=>'bg-red-100 text-red-700'] @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('contracts.show', $contract) }}" class="text-blue-600 hover:text-blue-700">{{ $contract->contract_number }}</a>
                    </td>
                    <td class="px-4 py-3">{{ optional($contract->tenant)->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ optional(optional($contract->room)->building)->name ?? '' }} – {{ optional($contract->room)->room_number ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs">
                        {{ $contract->start_date->format('d M Y') }}<br>{{ $contract->end_date->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3 text-right font-medium">${{ number_format($contract->monthly_rent) }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $sc[$contract->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.contracts.status_'.$contract->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('contracts.show', $contract) }}" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded"><i class="fa fa-eye text-xs"></i></a>
                            <a href="{{ route('contracts.edit', $contract) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('contracts.destroy', $contract) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('app.common.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">{{ __('app.contracts.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($contracts->hasPages())
    <div>{{ $contracts->links() }}</div>
    @endif
</div>
</x-app-layout>

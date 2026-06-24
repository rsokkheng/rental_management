<x-app-layout>
@section('title', __('app.utility_rates.title'))
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">{{ __('app.utility_rates.title') }}</h2>
        <a href="{{ route('utility-rates.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-plus mr-1"></i>{{ __('app.utility_rates.add') }}
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.utility_rates.type') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.utility_rates.rate_per_unit') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.utility_rates.min_charge') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.utility_rates.effective_from') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.utility_rates.effective_to') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.active') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rates as $rate)
                <tr class="hover:bg-gray-50 {{ $rate->is_active ? '' : 'opacity-60' }}">
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $rate->type === 'water' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ __('app.utility_rates.type_'.$rate->type) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right font-medium">${{ number_format($rate->rate_per_unit, 4) }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($rate->minimum_charge, 2) }}</td>
                    <td class="px-4 py-3">{{ $rate->effective_from->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $rate->effective_to ? $rate->effective_to->format('d M Y') : __('app.utility_rates.ongoing') }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $rate->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $rate->is_active ? __('app.common.yes') : __('app.common.no') }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('utility-rates.edit', $rate) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('utility-rates.destroy', $rate) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('app.common.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">{{ __('app.utility_rates.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($rates->hasPages())
    <div>{{ $rates->links() }}</div>
    @endif
</div>
</x-app-layout>

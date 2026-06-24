<x-app-layout>
@section('title', __('app.common.room') . ' ' . $room->room_number)
@php $sc = ['available'=>'bg-green-100 text-green-700','occupied'=>'bg-blue-100 text-blue-700','maintenance'=>'bg-amber-100 text-amber-700','inactive'=>'bg-gray-100 text-gray-600'] @endphp
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('rooms.index') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="fa fa-arrow-left mr-1"></i>{{ __('app.rooms.title') }}</a>
            <h2 class="text-lg font-semibold text-gray-800 mt-1">{{ __('app.common.room') }} {{ $room->room_number }} — {{ $room->building->name ?? '' }}</h2>
            <p class="text-sm text-gray-500">{{ $room->roomType->name ?? '' }} · {{ __('app.rooms.floor') }} {{ $room->floor }}</p>
        </div>
        <a href="{{ route('rooms.edit', $room) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-edit mr-1"></i>{{ __('app.common.edit') }}
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">{{ __('app.rooms.price') }}</p>
            <p class="text-2xl font-bold text-emerald-600">${{ number_format($room->price_per_month) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">{{ __('app.common.status') }}</p>
            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $sc[$room->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.rooms.status_'.$room->status) }}</span>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">{{ __('app.rooms.area') }}</p>
            <p class="text-2xl font-bold text-gray-800">{{ $room->area_sqm ? $room->area_sqm . ' m²' : '—' }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">{{ __('app.nav.contracts') }}</p>
            <p class="text-2xl font-bold text-blue-600">{{ $room->contracts->count() }}</p>
        </div>
    </div>

    @if($activeContract = $room->activeContract)
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-sm font-semibold text-blue-800 mb-2"><i class="fa fa-file-contract mr-2"></i>{{ __('app.contracts.active_contract') }}</h3>
                <div class="flex flex-wrap gap-4 text-sm text-blue-700">
                    <span><strong>{{ __('app.common.tenant') }}:</strong> {{ $activeContract->tenant->name }}</span>
                    <span><strong>{{ __('app.contracts.start_date') }}:</strong> {{ $activeContract->start_date->format('d M Y') }}</span>
                    <span><strong>{{ __('app.contracts.end_date') }}:</strong> {{ $activeContract->end_date->format('d M Y') }}</span>
                    <span><strong>{{ __('app.contracts.monthly_rent') }}:</strong> ${{ number_format($activeContract->monthly_rent) }}/mo</span>
                </div>
            </div>
            <a href="{{ route('contracts.show', $activeContract) }}" class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">{{ __('app.contracts.view_contract') }}</a>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 text-sm font-semibold text-gray-700">
            <i class="fa fa-history mr-2 text-gray-400"></i>{{ __('app.contracts.history') }}
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.contracts.number') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.tenant') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.contracts.period') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('app.contracts.monthly_rent') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($room->contracts as $contract)
                @php $csc = ['active'=>'bg-green-100 text-green-700','pending'=>'bg-yellow-100 text-yellow-700','expired'=>'bg-gray-100 text-gray-600','terminated'=>'bg-red-100 text-red-700'] @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><a href="{{ route('contracts.show', $contract) }}" class="text-blue-600 hover:underline">{{ $contract->contract_number }}</a></td>
                    <td class="px-4 py-3">{{ $contract->tenant->name }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $contract->start_date->format('d M Y') }} – {{ $contract->end_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($contract->monthly_rent) }}</td>
                    <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded-full text-xs {{ $csc[$contract->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.contracts.status_'.$contract->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">{{ __('app.contracts.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <span class="text-sm font-semibold text-gray-700"><i class="fa fa-wrench mr-2 text-gray-400"></i>{{ __('app.nav.maintenance') }}</span>
            <a href="{{ route('maintenance.create', ['room_id' => $room->id]) }}" class="text-xs px-3 py-1.5 border border-amber-500 text-amber-600 rounded-lg hover:bg-amber-50">
                <i class="fa fa-plus mr-1"></i>{{ __('app.maintenance.add') }}
            </a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.maintenance.title') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.maintenance.priority') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.status') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.common.date') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($room->maintenanceRequests as $req)
                @php $pc = ['low'=>'bg-gray-100 text-gray-600','medium'=>'bg-sky-100 text-sky-700','high'=>'bg-amber-100 text-amber-700','urgent'=>'bg-red-100 text-red-700'] @endphp
                @php $rsc = ['pending'=>'bg-yellow-100 text-yellow-700','in_progress'=>'bg-sky-100 text-sky-700','completed'=>'bg-green-100 text-green-700','cancelled'=>'bg-gray-100 text-gray-600'] @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><a href="{{ route('maintenance.show', $req) }}" class="text-blue-600 hover:underline">{{ $req->title }}</a></td>
                    <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded-full text-xs {{ $pc[$req->priority] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.maintenance.priority_'.$req->priority) }}</span></td>
                    <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded-full text-xs {{ $rsc[$req->status] ?? 'bg-gray-100 text-gray-600' }}">{{ __('app.maintenance.status_'.$req->status) }}</span></td>
                    <td class="px-4 py-3 text-gray-500">{{ $req->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">{{ __('app.maintenance.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>

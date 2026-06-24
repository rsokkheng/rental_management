<x-app-layout>
@section('title', 'Room Status Report')
@php
    $statusColor = ['available'=>['bg'=>'bg-emerald-100','text'=>'text-emerald-600','bar'=>'bg-emerald-500'],'occupied'=>['bg'=>'bg-blue-100','text'=>'text-blue-600','bar'=>'bg-blue-500'],'maintenance'=>['bg'=>'bg-amber-100','text'=>'text-amber-600','bar'=>'bg-amber-500'],'inactive'=>['bg'=>'bg-gray-100','text'=>'text-gray-500','bar'=>'bg-gray-400']];
    $badgeClass = ['available'=>'bg-emerald-100 text-emerald-700','occupied'=>'bg-blue-100 text-blue-700','maintenance'=>'bg-amber-100 text-amber-700','inactive'=>'bg-gray-100 text-gray-500'];
    $total = $rooms->count();
@endphp
<div class="space-y-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('reports.index') }}" class="text-sm text-gray-400 hover:text-gray-600"><i class="fa fa-arrow-left mr-1"></i>Reports</a>
        <h2 class="text-lg font-semibold text-gray-800">Room Status Report</h2>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach(['available','occupied','maintenance','inactive'] as $status)
        @php $count = $rooms->where('status', $status)->count(); $c = $statusColor[$status]; @endphp
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <div class="text-3xl font-bold {{ $c['text'] }}">{{ $count }}</div>
            <div class="text-sm text-gray-500 mt-1">{{ ucfirst($status) }}</div>
            @if($total > 0)
            <div class="mt-2 h-1 rounded-full bg-gray-100 overflow-hidden">
                <div class="h-full {{ $c['bar'] }}" style="width:{{ round($count/$total*100) }}%"></div>
            </div>
            <div class="text-xs text-gray-400 mt-1">{{ $total > 0 ? round($count/$total*100) : 0 }}%</div>
            @endif
        </div>
        @endforeach
    </div>

    @foreach($rooms->groupBy(fn($r) => optional($r->building)->name ?? 'Unknown') as $buildingName => $buildingRooms)
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 text-sm font-semibold text-gray-700">
            <i class="fa fa-building mr-2 text-blue-500"></i>{{ $buildingName }}
            <span class="text-gray-400 font-normal ml-1">({{ $buildingRooms->count() }} rooms)</span>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                <tr>
                    <th class="px-4 py-2.5 text-left">Room</th>
                    <th class="px-4 py-2.5 text-left">Type</th>
                    <th class="px-4 py-2.5 text-left">Floor</th>
                    <th class="px-4 py-2.5 text-right">Price/Month</th>
                    <th class="px-4 py-2.5 text-center">Status</th>
                    <th class="px-4 py-2.5 text-left">Tenant</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($buildingRooms as $room)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('rooms.show', $room) }}" class="hover:text-blue-600">{{ $room->room_number }}</a>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ optional($room->roomType)->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $room->floor }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($room->price_per_month, 0) }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $badgeClass[$room->status] ?? 'bg-gray-100 text-gray-500' }}">{{ ucfirst($room->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ optional(optional($room->activeContract)->tenant)->name ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach
</div>
</x-app-layout>

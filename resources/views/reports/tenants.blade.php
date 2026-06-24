<x-app-layout>
@section('title', 'Tenant Report')
<div class="space-y-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('reports.index') }}" class="text-sm text-gray-400 hover:text-gray-600"><i class="fa fa-arrow-left mr-1"></i>Reports</a>
        <h2 class="text-lg font-semibold text-gray-800">Tenant Report</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-left">Contact</th>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Contract #</th>
                    <th class="px-4 py-3 text-left">Contract Dates</th>
                    <th class="px-4 py-3 text-right">Monthly Rent</th>
                    <th class="px-4 py-3 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tenants as $tenant)
                @php
                    $contract = $tenant->contracts->where('status','active')->first() ?? $tenant->contracts->sortByDesc('created_at')->first();
                    $sc=['active'=>'bg-green-100 text-green-700','pending'=>'bg-amber-100 text-amber-700','expired'=>'bg-gray-100 text-gray-500','terminated'=>'bg-red-100 text-red-700'];
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <a href="{{ route('tenants.show', $tenant) }}" class="font-medium hover:text-blue-600">{{ $tenant->name }}</a>
                        <div class="text-xs text-gray-400 mt-0.5">{{ ucfirst(str_replace('_', ' ', $tenant->id_type ?? '')) }}: {{ $tenant->id_number ?? '' }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div>{{ $tenant->phone }}</div>
                        <div class="text-xs text-gray-400">{{ $tenant->email ?? '' }}</div>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ optional(optional($contract)->room)->room_number ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ optional($contract)->contract_number ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs">
                        @if($contract){{ $contract->start_date->format('d M Y') }} – {{ $contract->end_date->format('d M Y') }}@else —@endif
                    </td>
                    <td class="px-4 py-3 text-right">${{ $contract ? number_format($contract->monthly_rent, 2) : '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($contract)
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $sc[$contract->status] ?? 'bg-gray-100 text-gray-500' }}">{{ ucfirst($contract->status) }}</span>
                        @else<span class="text-xs text-gray-400">No contract</span>@endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">No tenants found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tenants->hasPages())
    <div>{{ $tenants->links() }}</div>
    @endif
</div>
</x-app-layout>

<x-app-layout>
@section('title', 'Service Fees')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">Service Fees</h2>
        <a href="{{ route('service-fees.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-plus mr-1"></i>Add Fee
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Type</th>
                    <th class="px-4 py-3 text-right">Amount</th>
                    <th class="px-4 py-3 text-left">Unit</th>
                    <th class="px-4 py-3 text-center">Active</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($fees as $fee)
                <tr class="hover:bg-gray-50 {{ $fee->is_active ? '' : 'opacity-60' }}">
                    <td class="px-4 py-3 font-medium">{{ $fee->name }}</td>
                    <td class="px-4 py-3">
                        @php
                            $typeClasses = ['fixed'=>'bg-green-100 text-green-700','per_unit'=>'bg-sky-100 text-sky-700','percentage'=>'bg-purple-100 text-purple-700'];
                            $cls = $typeClasses[$fee->fee_type] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $cls }}">{{ str_replace('_', ' ', ucfirst($fee->fee_type)) }}</span>
                    </td>
                    <td class="px-4 py-3 text-right font-medium">{{ $fee->fee_type==='percentage' ? $fee->amount.'%' : '$'.number_format($fee->amount, 2) }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $fee->unit_label ?? '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $fee->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $fee->is_active ? 'Yes' : 'No' }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('service-fees.edit', $fee) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded" title="Edit"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('service-fees.destroy', $fee) }}" method="POST" class="inline" onsubmit="return confirm('Delete fee?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded" title="Delete"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No service fees configured.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($fees->hasPages())
    <div>{{ $serviceFees->links() }}</div>
    @endif
</div>
</x-app-layout>

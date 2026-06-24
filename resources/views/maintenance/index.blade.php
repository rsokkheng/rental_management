<x-app-layout>
@section('title', 'Maintenance Requests')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">Maintenance Requests</h2>
        <a href="{{ route('maintenance.create') }}" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-medium hover:bg-amber-600">
            <i class="fa fa-plus mr-1"></i>New Request
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Title</th>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-center">Priority</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($requests as $req)
                @php
                    $priorityClass = ['low'=>'bg-gray-100 text-gray-600','medium'=>'bg-sky-100 text-sky-700','high'=>'bg-amber-100 text-amber-700','urgent'=>'bg-red-100 text-red-700'];
                    $statusClass = ['pending'=>'bg-amber-100 text-amber-700','in_progress'=>'bg-blue-100 text-blue-700','completed'=>'bg-green-100 text-green-700','cancelled'=>'bg-gray-100 text-gray-500'];
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <span class="font-medium">{{ optional($req->room)->room_number }}</span>
                        <span class="text-gray-400 text-xs ml-1">{{ optional(optional($req->room)->building)->name ?? '' }}</span>
                    </td>
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('maintenance.show', $req) }}" class="hover:text-blue-600">{{ $req->title }}</a>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ optional($req->tenant)->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $priorityClass[$req->priority] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($req->priority) }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusClass[$req->status] ?? 'bg-gray-100 text-gray-500' }}">{{ str_replace('_', ' ', ucfirst($req->status)) }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $req->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('maintenance.show', $req) }}" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded" title="View"><i class="fa fa-eye text-xs"></i></a>
                            <a href="{{ route('maintenance.edit', $req) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded" title="Edit"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('maintenance.destroy', $req) }}" method="POST" class="inline" onsubmit="return confirm('Delete request?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded" title="Delete"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">No maintenance requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($requests->hasPages())
    <div>{{ $requests->links() }}</div>
    @endif
</div>
</x-app-layout>

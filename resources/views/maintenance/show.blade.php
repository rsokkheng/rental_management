<x-app-layout>
@section('title', 'Maintenance Request')
@php
    $priorityClass = ['low'=>'bg-gray-100 text-gray-600','medium'=>'bg-sky-100 text-sky-700','high'=>'bg-amber-100 text-amber-700','urgent'=>'bg-red-100 text-red-700'];
    $statusClass = ['pending'=>'bg-amber-100 text-amber-700','in_progress'=>'bg-blue-100 text-blue-700','completed'=>'bg-green-100 text-green-700','cancelled'=>'bg-gray-100 text-gray-500'];
@endphp
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-start justify-between">
            <div>
                <h2 class="font-semibold text-gray-900">{{ $maintenance->title }}</h2>
                <p class="text-sm text-gray-400 mt-0.5">Room {{ optional($maintenance->room)->room_number }} — {{ optional(optional($maintenance->room)->building)->name ?? '' }}</p>
            </div>
            <div class="flex gap-2 ml-4 flex-shrink-0">
                <a href="{{ route('maintenance.edit', $maintenance) }}" class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-medium hover:bg-blue-700">
                    <i class="fa fa-edit mr-1"></i>Edit
                </a>
                <form action="{{ route('maintenance.destroy', $maintenance) }}" method="POST" class="inline" onsubmit="return confirm('Delete this request?')">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1.5 border border-red-300 text-red-600 rounded-lg text-xs hover:bg-red-50">
                        <i class="fa fa-trash mr-1"></i>Delete
                    </button>
                </form>
                <a href="{{ route('maintenance.index') }}" class="px-3 py-1.5 border border-gray-300 text-gray-600 rounded-lg text-xs hover:bg-gray-50">Back</a>
            </div>
        </div>

        <div class="p-5 space-y-4">
            <div class="flex gap-2">
                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $priorityClass[$maintenance->priority] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($maintenance->priority) }} Priority</span>
                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $statusClass[$maintenance->status] ?? 'bg-gray-100 text-gray-500' }}">{{ str_replace('_', ' ', ucfirst($maintenance->status)) }}</span>
            </div>

            @if($maintenance->description)
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Description</p>
                <p class="text-sm text-gray-700">{{ $maintenance->description }}</p>
            </div>
            @endif

            <dl class="space-y-1.5 text-sm">
                <div class="flex"><dt class="w-28 text-gray-500">Tenant</dt><dd>{{ optional($maintenance->tenant)->name ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-28 text-gray-500">Reported</dt><dd>{{ $maintenance->created_at->format('d F Y') }}</dd></div>
                @if($maintenance->completed_at)
                <div class="flex"><dt class="w-28 text-gray-500">Completed</dt><dd class="text-green-600">{{ $maintenance->completed_at->format('d F Y H:i') }}</dd></div>
                @endif
            </dl>

            @if($maintenance->resolution_notes)
            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                <p class="text-xs font-semibold text-green-700 uppercase tracking-wide mb-1">Resolution Notes</p>
                <p class="text-sm text-green-800">{{ $maintenance->resolution_notes }}</p>
            </div>
            @endif

            @if($maintenance->status === 'pending' || $maintenance->status === 'in_progress')
            <div class="pt-3 border-t border-gray-100">
                <form action="{{ route('maintenance.update', $maintenance) }}" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="title" value="{{ $maintenance->title }}">
                    <input type="hidden" name="priority" value="{{ $maintenance->priority }}">
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
                        <i class="fa fa-check mr-1"></i>Mark as Completed
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
</x-app-layout>

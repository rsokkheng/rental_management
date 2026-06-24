<x-app-layout>
@section('title', 'User Profile')
@php $rc=['admin'=>'bg-red-100 text-red-700','manager'=>'bg-blue-100 text-blue-700','staff'=>'bg-gray-100 text-gray-600'] @endphp
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-start justify-between">
            <div>
                <h2 class="font-semibold text-gray-900">{{ $user->name }}</h2>
                <p class="text-sm text-gray-400">{{ $user->email }}</p>
            </div>
            <div class="flex gap-1.5 flex-shrink-0 ml-4">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $rc[$user->role] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($user->role) }}</span>
                <span class="px-2 py-0.5 rounded-full text-xs {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span>
            </div>
        </div>

        <div class="p-5">
            <dl class="space-y-2 text-sm mb-5">
                <div class="flex border-b border-gray-50 pb-2"><dt class="w-36 text-gray-400">Member Since</dt><dd>{{ $user->created_at->format('d F Y') }}</dd></div>
                <div class="flex pb-2"><dt class="w-36 text-gray-400">Payments Received</dt><dd>{{ $user->receivedPayments->count() }} transactions</dd></div>
            </dl>

            <div class="flex gap-2">
                <a href="{{ route('users.edit', $user) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <i class="fa fa-edit mr-1"></i>Edit
                </a>
                @if($user->id !== auth()->id())
                <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Delete user?')">
                    @csrf @method('DELETE')
                    <button class="px-4 py-2 border border-red-300 text-red-600 rounded-lg text-sm hover:bg-red-50">
                        <i class="fa fa-trash mr-1"></i>Delete
                    </button>
                </form>
                @endif
                <a href="{{ route('users.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50">Back</a>
            </div>
        </div>
    </div>
</div>
</x-app-layout>

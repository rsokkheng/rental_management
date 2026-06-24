<x-app-layout>
@section('title', 'Users & Roles')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">Users & Roles</h2>
        <a href="{{ route('users.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <i class="fa fa-plus mr-1"></i>Add User
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-center">Role</th>
                    <th class="px-4 py-3 text-center">Active</th>
                    <th class="px-4 py-3 text-left">Joined</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                @php $rc=['admin'=>'bg-red-100 text-red-700','manager'=>'bg-blue-100 text-blue-700','staff'=>'bg-gray-100 text-gray-600'] @endphp
                <tr class="hover:bg-gray-50 {{ !$user->is_active ? 'opacity-60' : '' }}">
                    <td class="px-4 py-3 font-medium">
                        {{ $user->name }}
                        @if($user->id === auth()->id())<span class="ml-1 px-1.5 py-0.5 rounded-full text-xs bg-sky-100 text-sky-700">you</span>@endif
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $rc[$user->role] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($user->role) }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $user->is_active ? 'Yes' : 'No' }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('users.show', $user) }}" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded" title="View"><i class="fa fa-eye text-xs"></i></a>
                            <a href="{{ route('users.edit', $user) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded" title="Edit"><i class="fa fa-edit text-xs"></i></a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Delete user?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded" title="Delete"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div>{{ $users->links() }}</div>
    @endif
</div>
</x-app-layout>

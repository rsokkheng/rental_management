<x-app-layout>
@section('title', __('app.tenants.title'))
<div class="space-y-4">
    <div class="bg-white rounded-xl shadow-sm p-4">
        <form class="flex flex-wrap gap-3 items-end" method="GET">
            <div class="flex-1 min-w-48">
                <label class="block text-xs text-gray-500 mb-1">{{ __('app.common.search') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('app.tenants.search_placeholder') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm font-medium hover:bg-gray-900">
                    <i class="fa fa-search mr-1"></i>{{ __('app.common.search') }}
                </button>
                <a href="{{ route('tenants.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50">{{ __('app.common.reset') }}</a>
            </div>
            <div class="ml-auto">
                <a href="{{ route('tenants.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <i class="fa fa-plus mr-1"></i>{{ __('app.tenants.add') }}
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('app.tenants.name') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.tenants.phone') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.tenants.email') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('app.tenants.id_number') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.nav.contracts') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tenants as $tenant)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('tenants.show', $tenant) }}" class="text-blue-600 hover:text-blue-700">{{ $tenant->name }}</a>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $tenant->phone }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $tenant->email ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $tenant->id_number ?? '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs bg-blue-100 text-blue-700">{{ $tenant->contracts_count }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('tenants.show', $tenant) }}" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded"><i class="fa fa-eye text-xs"></i></a>
                            <a href="{{ route('tenants.edit', $tenant) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><i class="fa fa-edit text-xs"></i></a>
                            <form action="{{ route('tenants.destroy', $tenant) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('app.common.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-red-600 hover:bg-red-50 rounded"><i class="fa fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">{{ __('app.tenants.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tenants->hasPages())
    <div>{{ $tenants->links() }}</div>
    @endif
</div>
</x-app-layout>

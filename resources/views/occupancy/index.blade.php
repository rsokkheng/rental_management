<x-app-layout>
@section('title', 'Occupancy Management')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">Occupancy Management</h2>
        <button type="button" onclick="document.getElementById('checkInModal').classList.remove('hidden')"
                class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
            <i class="fa fa-sign-in-alt mr-1"></i>Check In
        </button>
    </div>

    {{-- Currently Occupied --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 text-sm font-semibold text-gray-700">
            <i class="fa fa-bed mr-2 text-blue-500"></i>Currently Occupied
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-left">Contract</th>
                    <th class="px-4 py-3 text-left">Check-In Date</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($activeAssignments as $assignment)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <span class="font-medium">{{ optional($assignment->room)->room_number }}</span>
                        <span class="text-gray-400 text-xs ml-1">{{ optional(optional($assignment->room)->building)->name ?? '' }}</span>
                    </td>
                    <td class="px-4 py-3 font-medium">{{ optional($assignment->tenant)->name }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('contracts.show', $assignment->contract) }}" class="text-blue-600 hover:underline text-xs">{{ optional($assignment->contract)->contract_number }}</a>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $assignment->check_in_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <form action="{{ route('occupancy.check-out', $assignment) }}" method="POST" class="inline" onsubmit="return confirm('Check out this tenant?')">
                                @csrf
                                <button class="px-3 py-1 border border-red-300 text-red-600 rounded text-xs hover:bg-red-50">Check Out</button>
                            </form>
                            <button type="button"
                                    onclick="openTransferModal('{{ $assignment->id }}')"
                                    class="px-3 py-1 border border-amber-300 text-amber-600 rounded text-xs hover:bg-amber-50">Transfer</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">No active occupants.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Available Rooms --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 text-sm font-semibold text-gray-700">
            <i class="fa fa-door-open mr-2 text-emerald-500"></i>Available Rooms
            <span class="text-gray-400 font-normal ml-1">({{ $availableRooms->count() }} rooms)</span>
        </div>
        <div class="p-4 grid grid-cols-2 md:grid-cols-4 gap-3">
            @forelse($availableRooms as $room)
            <div class="border border-emerald-200 rounded-lg p-3 text-center">
                <div class="font-semibold text-sm">Room {{ $room->room_number }}</div>
                <div class="text-xs text-gray-500">{{ optional($room->building)->name ?? '' }}</div>
                <div class="text-xs text-gray-400">{{ optional($room->roomType)->name ?? '' }}</div>
                <div class="text-emerald-600 font-medium text-sm mt-1">${{ number_format($room->price_per_month, 0) }}/mo</div>
            </div>
            @empty
            <div class="col-span-4 py-6 text-center text-gray-400">No available rooms.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Check-In Modal --}}
<div id="checkInModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800"><i class="fa fa-sign-in-alt mr-2 text-emerald-600"></i>Check In Tenant</h3>
            <button type="button" onclick="document.getElementById('checkInModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <form action="{{ route('occupancy.check-in') }}" method="POST">
            @csrf
            <div class="p-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contract <span class="text-red-500">*</span></label>
                    <select name="contract_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Select active contract</option>
                        @foreach($activeContracts as $contract)
                        <option value="{{ $contract->id }}">{{ $contract->contract_number }} — {{ optional($contract->tenant)->name }} — Room {{ optional($contract->room)->room_number }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Check-In Date <span class="text-red-500">*</span></label>
                    <input type="date" name="check_in_date" value="{{ now()->format('Y-m-d') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="check_in_notes" rows="2"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
            </div>
            <div class="flex gap-2 px-5 py-4 border-t border-gray-100">
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
                    <i class="fa fa-check mr-1"></i>Check In
                </button>
                <button type="button" onclick="document.getElementById('checkInModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">Cancel</button>
            </div>
        </form>
    </div>
</div>

{{-- Transfer Modal --}}
<div id="transferModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800"><i class="fa fa-exchange-alt mr-2 text-amber-600"></i>Transfer to Another Room</h3>
            <button type="button" onclick="document.getElementById('transferModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <form id="transferForm" action="" method="POST">
            @csrf
            <div class="p-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Room <span class="text-red-500">*</span></label>
                    <select name="new_room_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Select available room</option>
                        @foreach($availableRooms as $room)
                        <option value="{{ $room->id }}">Room {{ $room->room_number }} — {{ optional($room->building)->name }} ({{ optional($room->roomType)->name }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transfer Date <span class="text-red-500">*</span></label>
                    <input type="date" name="transfer_date" value="{{ now()->format('Y-m-d') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="flex gap-2 px-5 py-4 border-t border-gray-100">
                <button type="submit" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-medium hover:bg-amber-600">
                    <i class="fa fa-exchange-alt mr-1"></i>Transfer
                </button>
                <button type="button" onclick="document.getElementById('transferModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">Cancel</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openTransferModal(assignmentId) {
    document.getElementById('transferForm').action = '/occupancy/' + assignmentId + '/transfer';
    document.getElementById('transferModal').classList.remove('hidden');
}
</script>
@endpush
</x-app-layout>

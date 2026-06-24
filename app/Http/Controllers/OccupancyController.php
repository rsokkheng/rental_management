<?php

namespace App\Http\Controllers;

use App\Models\RentalContract;
use App\Models\Room;
use App\Models\RoomAssignment;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OccupancyController extends Controller
{
    public function index(Request $request)
    {
        $query = RoomAssignment::with(['room.building', 'tenant', 'contract']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $activeAssignments = RoomAssignment::with(['room.building', 'tenant', 'contract'])
            ->where('status', 'active')
            ->latest()
            ->get();
        $availableRooms  = Room::where('status', 'available')->with('building', 'roomType')->get();
        $activeContracts = RentalContract::with(['room.building', 'tenant'])->where('status', 'active')->get();

        return view('occupancy.index', compact('activeAssignments', 'availableRooms', 'activeContracts'));
    }

    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'contract_id'     => 'required|exists:rental_contracts,id',
            'check_in_date'   => 'required|date',
            'check_in_notes'  => 'nullable|string',
        ]);

        $contract = RentalContract::with(['room', 'tenant'])->findOrFail($validated['contract_id']);

        DB::transaction(function () use ($validated, $contract) {
            RoomAssignment::create([
                'room_id'        => $contract->room_id,
                'tenant_id'      => $contract->tenant_id,
                'contract_id'    => $contract->id,
                'check_in_date'  => $validated['check_in_date'],
                'check_in_notes' => $validated['check_in_notes'],
                'status'         => 'active',
                'checked_in_by'  => auth()->id(),
            ]);

            $contract->room->update(['status' => 'occupied']);
            $contract->update(['status' => 'active']);
        });

        return redirect()->route('occupancy.index')->with('success', 'Tenant checked in successfully.');
    }

    public function checkOut(Request $request, RoomAssignment $assignment)
    {
        DB::transaction(function () use ($request, $assignment) {
            $assignment->update([
                'check_out_date'  => $request->input('check_out_date', now()->format('Y-m-d')),
                'check_out_notes' => $request->input('check_out_notes'),
                'status'          => 'checked_out',
                'checked_out_by'  => auth()->id(),
            ]);

            $assignment->room->update(['status' => 'available']);
            $assignment->contract->update(['status' => 'expired']);
        });

        return redirect()->route('occupancy.index')->with('success', 'Tenant checked out successfully.');
    }

    public function transfer(Request $request, RoomAssignment $assignment)
    {
        $validated = $request->validate([
            'new_room_id'    => 'required|exists:rooms,id',
            'transfer_date'  => 'required|date',
            'notes'          => 'nullable|string',
        ]);

        $newRoom = Room::findOrFail($validated['new_room_id']);

        if ($newRoom->status !== 'available') {
            return back()->with('error', 'Selected room is not available.');
        }

        DB::transaction(function () use ($validated, $assignment, $newRoom) {
            $assignment->update(['status' => 'transferred', 'check_out_date' => $validated['transfer_date']]);
            $assignment->room->update(['status' => 'available']);

            RoomAssignment::create([
                'room_id'        => $newRoom->id,
                'tenant_id'      => $assignment->tenant_id,
                'contract_id'    => $assignment->contract_id,
                'check_in_date'  => $validated['transfer_date'],
                'check_in_notes' => $validated['notes'],
                'status'         => 'active',
                'checked_in_by'  => auth()->id(),
            ]);

            $newRoom->update(['status' => 'occupied']);
            $assignment->contract->update(['room_id' => $newRoom->id]);
        });

        return redirect()->route('occupancy.index')->with('success', 'Room transfer completed.');
    }
}

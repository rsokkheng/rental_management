<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('roomType');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }
        if ($request->filled('search')) {
            $query->where('room_number', 'like', '%' . $request->search . '%');
        }

        $rooms = $query->orderBy('room_number')->paginate(12)->withQueryString();
        $roomTypes = RoomType::all();

        return view('rooms.index', compact('rooms', 'roomTypes'));
    }

    public function create()
    {
        $buildings = Building::where('is_active', true)->get();
        $roomTypes = RoomType::all();
        return view('rooms.create', compact('buildings', 'roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'building_id'     => 'required|exists:buildings,id',
            'room_type_id'    => 'required|exists:room_types,id',
            'room_number'     => 'required|string',
            'floor'           => 'required|integer|min:1',
            'area_sqm'        => 'nullable|numeric|min:0',
            'price_per_month' => 'required|numeric|min:0',
            'status'          => 'required|in:available,occupied,maintenance,inactive',
            'description'     => 'nullable|string',
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully.');
    }

    public function show(Room $room)
    {
        $room->load(['roomType', 'contracts.tenant', 'maintenanceRequests']);
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $buildings = Building::where('is_active', true)->get();
        $roomTypes = RoomType::all();
        return view('rooms.edit', compact('room', 'buildings', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'building_id'     => 'required|exists:buildings,id',
            'room_type_id'    => 'required|exists:room_types,id',
            'room_number'     => 'required|string',
            'floor'           => 'required|integer|min:1',
            'area_sqm'        => 'nullable|numeric|min:0',
            'price_per_month' => 'required|numeric|min:0',
            'status'          => 'required|in:available,occupied,maintenance,inactive',
            'description'     => 'nullable|string',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->contracts()->where('status', 'active')->exists()) {
            return back()->with('error', 'Cannot delete a room with an active contract.');
        }

        $room->deactivate();

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->latest()->paginate(10);
        return view('room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('room-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:room_types',
            'description' => 'nullable|string',
            'base_price'  => 'required|numeric|min:0',
            'capacity'    => 'required|integer|min:1',
            'amenities'   => 'nullable|array',
        ]);

        RoomType::create($validated);

        return redirect()->route('room-types.index')->with('success', 'Room type created successfully.');
    }

    public function show(RoomType $roomType)
    {
        $roomType->load('rooms');
        return view('room-types.show', compact('roomType'));
    }

    public function edit(RoomType $roomType)
    {
        return view('room-types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:room_types,name,' . $roomType->id,
            'description' => 'nullable|string',
            'base_price'  => 'required|numeric|min:0',
            'capacity'    => 'required|integer|min:1',
            'amenities'   => 'nullable|array',
        ]);

        $roomType->update($validated);

        return redirect()->route('room-types.index')->with('success', 'Room type updated successfully.');
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return back()->with('error', 'Cannot delete room type with existing rooms.');
        }

        $roomType->deactivate();

        return redirect()->route('room-types.index')->with('success', 'Room type deleted successfully.');
    }
}

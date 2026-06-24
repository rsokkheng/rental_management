<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function index()
    {
        $buildings = Building::withCount('rooms')->latest()->paginate(10);
        return view('buildings.index', compact('buildings'));
    }

    public function create()
    {
        return view('buildings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'code'         => 'nullable|string|max:20|unique:buildings',
            'address'      => 'nullable|string',
            'total_floors' => 'required|integer|min:1',
            'description'  => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        Building::create($validated);

        return redirect()->route('buildings.index')->with('success', 'Building created successfully.');
    }

    public function show(Building $building)
    {
        $building->load(['rooms.roomType']);
        return view('buildings.show', compact('building'));
    }

    public function edit(Building $building)
    {
        return view('buildings.edit', compact('building'));
    }

    public function update(Request $request, Building $building)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'code'         => 'nullable|string|max:20|unique:buildings,code,' . $building->id,
            'address'      => 'nullable|string',
            'total_floors' => 'required|integer|min:1',
            'description'  => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $building->update($validated);

        return redirect()->route('buildings.index')->with('success', 'Building updated successfully.');
    }

    public function destroy(Building $building)
    {
        if ($building->rooms()->exists()) {
            return back()->with('error', 'Cannot delete building with existing rooms.');
        }

        $building->deactivate();

        return redirect()->route('buildings.index')->with('success', 'Building deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\UtilityRate;
use Illuminate\Http\Request;

class UtilityRateController extends Controller
{
    public function index()
    {
        $rates = UtilityRate::latest()->paginate(15);
        return view('utility-rates.index', compact('rates'));
    }

    public function create()
    {
        return view('utility-rates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'           => 'required|in:water,electricity',
            'rate_per_unit'  => 'required|numeric|min:0',
            'minimum_charge' => 'nullable|numeric|min:0',
            'effective_from' => 'required|date',
            'effective_to'   => 'nullable|date|after:effective_from',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($validated['is_active']) {
            UtilityRate::where('type', $validated['type'])
                ->where('is_active', true)
                ->update(['is_active' => false]);
        }

        UtilityRate::create($validated);

        return redirect()->route('utility-rates.index')->with('success', 'Utility rate created successfully.');
    }

    public function show(UtilityRate $utilityRate)
    {
        return view('utility-rates.show', compact('utilityRate'));
    }

    public function edit(UtilityRate $utilityRate)
    {
        return view('utility-rates.edit', compact('utilityRate'));
    }

    public function update(Request $request, UtilityRate $utilityRate)
    {
        $validated = $request->validate([
            'type'           => 'required|in:water,electricity',
            'rate_per_unit'  => 'required|numeric|min:0',
            'minimum_charge' => 'nullable|numeric|min:0',
            'effective_from' => 'required|date',
            'effective_to'   => 'nullable|date|after:effective_from',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $utilityRate->update($validated);

        return redirect()->route('utility-rates.index')->with('success', 'Utility rate updated successfully.');
    }

    public function destroy(UtilityRate $utilityRate)
    {
        $utilityRate->deactivate();
        return redirect()->route('utility-rates.index')->with('success', 'Utility rate deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ServiceFee;
use Illuminate\Http\Request;

class ServiceFeeController extends Controller
{
    public function index()
    {
        $fees = ServiceFee::latest()->paginate(15);
        return view('service-fees.index', compact('fees'));
    }

    public function create()
    {
        return view('service-fees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'fee_type'    => 'required|in:fixed,per_unit,percentage',
            'amount'      => 'required|numeric|min:0',
            'unit_label'  => 'nullable|string|max:50',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        ServiceFee::create($validated);

        return redirect()->route('service-fees.index')->with('success', 'Service fee created successfully.');
    }

    public function show(ServiceFee $serviceFee)
    {
        return view('service-fees.show', compact('serviceFee'));
    }

    public function edit(ServiceFee $serviceFee)
    {
        return view('service-fees.edit', compact('serviceFee'));
    }

    public function update(Request $request, ServiceFee $serviceFee)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'fee_type'    => 'required|in:fixed,per_unit,percentage',
            'amount'      => 'required|numeric|min:0',
            'unit_label'  => 'nullable|string|max:50',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $serviceFee->update($validated);

        return redirect()->route('service-fees.index')->with('success', 'Service fee updated successfully.');
    }

    public function destroy(ServiceFee $serviceFee)
    {
        $serviceFee->deactivate();
        return redirect()->route('service-fees.index')->with('success', 'Service fee deleted successfully.');
    }
}

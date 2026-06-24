<?php

namespace App\Http\Controllers;

use App\Models\MeterReading;
use App\Models\RentalContract;
use App\Models\UtilityRate;
use Illuminate\Http\Request;

class MeterReadingController extends Controller
{
    public function index(Request $request)
    {
        $query = MeterReading::with(['contract.tenant', 'room.building']);

        if ($request->filled('month')) {
            $query->whereYear('reading_month', substr($request->month, 0, 4))
                  ->whereMonth('reading_month', substr($request->month, 5, 2));
        }

        $readings = $query->latest('reading_month')->paginate(15)->withQueryString();

        return view('meter-readings.index', compact('readings'));
    }

    public function create(Request $request)
    {
        $contracts = RentalContract::with(['room.building', 'tenant'])
            ->where('status', 'active')
            ->get();
        $selectedContract = $request->contract_id ? RentalContract::with(['room'])->find($request->contract_id) : null;
        $waterRate        = UtilityRate::currentRate('water');
        $electricityRate  = UtilityRate::currentRate('electricity');

        return view('meter-readings.create', compact('contracts', 'selectedContract', 'waterRate', 'electricityRate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contract_id'           => 'required|exists:rental_contracts,id',
            'reading_month'         => 'required|date',
            'water_previous'        => 'required|numeric|min:0',
            'water_current'         => 'required|numeric|gte:water_previous',
            'electricity_previous'  => 'required|numeric|min:0',
            'electricity_current'   => 'required|numeric|gte:electricity_previous',
            'water_rate'            => 'nullable|numeric|min:0',
            'electricity_rate'      => 'nullable|numeric|min:0',
            'notes'                 => 'nullable|string',
        ]);

        $contract = RentalContract::find($validated['contract_id']);
        $validated['room_id']      = $contract->room_id;
        $validated['recorded_by']  = auth()->id();

        MeterReading::create($validated);

        return redirect()->route('meter-readings.index')->with('success', 'Meter reading recorded successfully.');
    }

    public function show(MeterReading $meterReading)
    {
        $meterReading->load(['contract.tenant', 'room.building', 'recorder']);
        return view('meter-readings.show', compact('meterReading'));
    }

    public function edit(MeterReading $meterReading)
    {
        $contracts = RentalContract::with(['room.building', 'tenant'])->where('status', 'active')->get();
        return view('meter-readings.edit', compact('meterReading', 'contracts'));
    }

    public function update(Request $request, MeterReading $meterReading)
    {
        $validated = $request->validate([
            'water_previous'        => 'required|numeric|min:0',
            'water_current'         => 'required|numeric|gte:water_previous',
            'electricity_previous'  => 'required|numeric|min:0',
            'electricity_current'   => 'required|numeric|gte:electricity_previous',
            'water_rate'            => 'nullable|numeric|min:0',
            'electricity_rate'      => 'nullable|numeric|min:0',
            'notes'                 => 'nullable|string',
        ]);

        $meterReading->update($validated);

        return redirect()->route('meter-readings.index')->with('success', 'Meter reading updated successfully.');
    }

    public function destroy(MeterReading $meterReading)
    {
        $meterReading->deactivate();
        return redirect()->route('meter-readings.index')->with('success', 'Meter reading deleted successfully.');
    }
}

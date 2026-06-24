<?php

namespace App\Http\Controllers;

use App\Models\RentalContract;
use App\Models\Room;
use App\Models\Tenant;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class RentalContractController extends Controller
{
    public function index(Request $request)
    {
        $query = RentalContract::with(['room', 'tenant']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('contract_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('tenant', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $contracts = $query->latest()->paginate(12)->withQueryString();

        return view('contracts.index', compact('contracts'));
    }

    public function create()
    {
        $rooms = Room::with('building')
            ->where('status', 'available')
            ->when(old('room_id') ?: request('room_id'), fn($q, $v) => $q->orWhere('id', $v))
            ->get();
        $tenants = Tenant::all();
        return view('contracts.create', compact('rooms', 'tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'                  => 'required|exists:rooms,id',
            'tenant_id'                => 'required|exists:tenants,id',
            'start_date'               => 'required|date',
            'end_date'                 => 'required|date|after:start_date',
            'monthly_rent'             => 'required|numeric|min:0',
            'deposit_amount'           => 'required|numeric|min:0',
            'water_rate_per_unit'      => 'nullable|numeric|min:0',
            'electricity_rate_per_unit'=> 'nullable|numeric|min:0',
            'status'                   => 'required|in:pending,active,expired,terminated',
            'notes'                    => 'nullable|string',
        ]);

        $validated['contract_number'] = RentalContract::generateContractNumber();

        $contract = RentalContract::create($validated);

        if ($validated['status'] === 'active') {
            Room::find($validated['room_id'])->update(['status' => 'occupied']);
        }

        $contract->load(['room', 'tenant']);
        app(TelegramService::class)->notifyAdmin(
            "📝 <b>New Contract Created</b>\n" .
            "Tenant: " . optional($contract->tenant)->name . "\n" .
            "Room: " . optional($contract->room)->room_number . "\n" .
            "Rent: $" . number_format($contract->monthly_rent, 2) . "/mo\n" .
            "Status: {$contract->status}\n" .
            "Period: {$contract->start_date->format('d M Y')} – {$contract->end_date->format('d M Y')}"
        );

        return redirect()->route('contracts.show', $contract)->with('success', 'Contract created successfully.');
    }

    public function show(RentalContract $contract)
    {
        $contract->load(['room.roomType', 'tenant', 'payments', 'invoices']);
        return view('contracts.show', compact('contract'));
    }

    public function edit(RentalContract $contract)
    {
        $rooms   = Room::where('status', 'available')->orWhere('id', $contract->room_id)->get();
        $tenants = Tenant::all();
        return view('contracts.edit', compact('contract', 'rooms', 'tenants'));
    }

    public function update(Request $request, RentalContract $contract)
    {
        $validated = $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'tenant_id'      => 'required|exists:tenants,id',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after:start_date',
            'monthly_rent'   => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'status'         => 'required|in:pending,active,expired,terminated',
            'notes'          => 'nullable|string',
        ]);

        $oldStatus = $contract->status;
        $contract->update($validated);

        if ($oldStatus !== 'active' && $validated['status'] === 'active') {
            Room::find($validated['room_id'])->update(['status' => 'occupied']);
        } elseif ($oldStatus === 'active' && in_array($validated['status'], ['expired', 'terminated'])) {
            Room::find($contract->room_id)->update(['status' => 'available']);
        }

        return redirect()->route('contracts.show', $contract)->with('success', 'Contract updated successfully.');
    }

    public function destroy(RentalContract $contract)
    {
        if ($contract->status === 'active') {
            $contract->room->update(['status' => 'available']);
        }

        $contract->deactivate();

        return redirect()->route('contracts.index')->with('success', 'Contract deleted successfully.');
    }
}

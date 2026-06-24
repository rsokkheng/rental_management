<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Room;
use App\Models\Tenant;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenanceRequest::with(['room.building', 'tenant']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $requests = $query->latest()->paginate(15)->withQueryString();

        return view('maintenance.index', compact('requests'));
    }

    public function create()
    {
        $rooms   = Room::with('building')->get();
        $tenants = Tenant::all();
        return view('maintenance.create', compact('rooms', 'tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'     => 'required|exists:rooms,id',
            'tenant_id'   => 'nullable|exists:tenants,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:low,medium,high,urgent',
        ]);

        $validated['status'] = 'pending';
        $maintenance = MaintenanceRequest::create($validated);
        $maintenance->load('room');

        $priority = strtoupper($maintenance->priority);
        $emoji    = match($maintenance->priority) {
            'urgent' => '🚨', 'high' => '🔴', 'medium' => '🟡', default => '🟢',
        };

        app(TelegramService::class)->notifyAdmin(
            "{$emoji} <b>New Maintenance Request [{$priority}]</b>\n" .
            "Room: " . optional($maintenance->room)->room_number . "\n" .
            "Title: {$maintenance->title}\n" .
            "Details: {$maintenance->description}"
        );

        return redirect()->route('maintenance.index')->with('success', 'Maintenance request submitted.');
    }

    public function show(MaintenanceRequest $maintenance)
    {
        return view('maintenance.show', compact('maintenance'));
    }

    public function edit(MaintenanceRequest $maintenance)
    {
        $rooms   = Room::with('building')->get();
        $tenants = Tenant::all();
        return view('maintenance.edit', compact('maintenance', 'rooms', 'tenants'));
    }

    public function update(Request $request, MaintenanceRequest $maintenance)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'required|string',
            'priority'         => 'required|in:low,medium,high,urgent',
            'status'           => 'required|in:pending,in_progress,completed,cancelled',
            'resolution_notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'completed' && !$maintenance->completed_at) {
            $validated['completed_at'] = now();
        }

        $maintenance->update($validated);

        return redirect()->route('maintenance.show', $maintenance)->with('success', 'Maintenance request updated.');
    }

    public function destroy(MaintenanceRequest $maintenance)
    {
        $maintenance->deactivate();
        return redirect()->route('maintenance.index')->with('success', 'Maintenance request deleted.');
    }
}

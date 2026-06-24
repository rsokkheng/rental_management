<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\RentalContract;
use App\Models\Room;
use App\Models\Tenant;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms'         => Room::count(),
            'available_rooms'     => Room::where('status', 'available')->count(),
            'occupied_rooms'      => Room::where('status', 'occupied')->count(),
            'maintenance_rooms'   => Room::where('status', 'maintenance')->count(),
            'total_tenants'       => Tenant::count(),
            'active_contracts'    => RentalContract::where('status', 'active')->count(),
            'monthly_revenue'     => Payment::whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)->sum('amount'),
            'outstanding_balance' => Invoice::whereIn('status', ['unpaid', 'partial'])
                ->selectRaw('SUM(total_amount - paid_amount) as bal')->value('bal') ?? 0,
            'pending_maintenance' => MaintenanceRequest::whereIn('status', ['pending', 'in_progress'])->count(),
            'unpaid_invoices'     => Invoice::whereIn('status', ['unpaid', 'partial'])->count(),
        ];

        $recentContracts = RentalContract::with(['room.building', 'tenant'])
            ->latest()->take(5)->get();

        $recentPayments = Payment::with(['contract.room.building', 'contract.tenant'])
            ->latest()->take(5)->get();

        $pendingMaintenance = MaintenanceRequest::with(['room.building'])
            ->whereIn('status', ['pending', 'in_progress'])
            ->latest()->take(5)->get();

        $unpaidInvoices = Invoice::with(['contract.room.building', 'contract.tenant'])
            ->whereIn('status', ['unpaid', 'partial'])
            ->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'stats', 'recentContracts', 'recentPayments', 'pendingMaintenance', 'unpaidInvoices'
        ));
    }
}

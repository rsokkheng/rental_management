<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MeterReading;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function monthlyIncome(Request $request)
    {
        $year = $request->get('year', now()->year);

        $monthlyData = Invoice::selectRaw('
                MONTH(invoice_month) as month,
                SUM(total_amount) as total_invoiced,
                SUM(paid_amount) as total_paid,
                COUNT(*) as invoice_count
            ')
            ->whereYear('invoice_month', $year)
            ->whereIn('status', ['unpaid', 'partial', 'paid'])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('reports.monthly-income', compact('monthlyData', 'year'));
    }

    public function unpaidInvoices(Request $request)
    {
        $invoices = Invoice::with(['contract.room.building', 'contract.tenant'])
            ->whereIn('status', ['unpaid', 'partial'])
            ->when($request->filled('overdue_only'), fn($q) => $q->where('due_date', '<', now()))
            ->latest('due_date')
            ->paginate(20)
            ->withQueryString();

        return view('reports.unpaid-invoices', compact('invoices'));
    }

    public function utilityUsage(Request $request)
    {
        $year = $request->get('year', now()->year);

        $usageData = MeterReading::selectRaw('
                MONTH(reading_month) as month,
                COUNT(*) as reading_count,
                SUM(water_current - water_previous) as total_water,
                SUM(electricity_current - electricity_previous) as total_electricity,
                SUM((water_current - water_previous) * water_rate) as water_charges,
                SUM((electricity_current - electricity_previous) * electricity_rate) as electricity_charges
            ')
            ->whereYear('reading_month', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('reports.utility-usage', compact('usageData', 'year'));
    }

    public function roomStatus()
    {
        $rooms = Room::with(['building', 'roomType', 'activeContract.tenant'])
            ->orderBy('building_id')
            ->orderBy('room_number')
            ->get();

        return view('reports.room-status', compact('rooms'));
    }

    public function tenantReport(Request $request)
    {
        $tenants = Tenant::with(['contracts.room.building'])
            ->when($request->filled('search'), fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('reports.tenants', compact('tenants'));
    }

    public function paymentReport(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->format('Y-m-d'));
        $to   = $request->get('to', now()->endOfMonth()->format('Y-m-d'));

        $payments = Payment::with(['contract.room', 'contract.tenant', 'invoice', 'receiver'])
            ->whereBetween('payment_date', [$from, $to])
            ->latest('payment_date')
            ->paginate(20)
            ->withQueryString();

        return view('reports.payments', compact('payments', 'from', 'to'));
    }
}

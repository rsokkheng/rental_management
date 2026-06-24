<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MeterReading;
use App\Models\RentalContract;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['contract.room.building', 'contract.tenant']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('month')) {
            $query->whereYear('invoice_month', substr($request->month, 0, 4))
                  ->whereMonth('invoice_month', substr($request->month, 5, 2));
        }

        $invoices = $query->latest()->paginate(15)->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request)
    {
        $contracts = RentalContract::with(['room.building', 'tenant', 'contractServiceFees.serviceFee'])
            ->where('status', 'active')
            ->get();

        $currentMonth = now()->format('Y-m');

        $contracts->each(function ($contract) use ($currentMonth) {
            $reading = MeterReading::where('contract_id', $contract->id)
                ->latest('reading_month')
                ->first();
            $contract->latest_water_charge       = $reading ? $reading->water_charge : 0;
            $contract->latest_electricity_charge = $reading ? $reading->electricity_charge : 0;
            $contract->service_fee_total = $contract->contractServiceFees
                ->where('is_active', true)
                ->sum(fn($csf) => $csf->effective_amount);
            $contract->outstanding_balance = Invoice::where('contract_id', $contract->id)
                ->whereIn('status', ['unpaid', 'partial'])
                ->get()
                ->sum(fn($inv) => $inv->remaining_amount);

        });

        // Remove contracts that already have a paid invoice for the current month
        $contracts = $contracts->filter(fn($contract) => ! Invoice::where('contract_id', $contract->id)
            ->whereYear('invoice_month', substr($currentMonth, 0, 4))
            ->whereMonth('invoice_month', substr($currentMonth, 5, 2))
            ->where('status', 'paid')
            ->exists()
        );

        $selectedContract = $request->contract_id
            ? RentalContract::with(['room', 'tenant', 'contractServiceFees.serviceFee'])->find($request->contract_id)
            : null;

        return view('invoices.create', compact('contracts', 'selectedContract'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contract_id'       => 'required|exists:rental_contracts,id',
            'invoice_month'     => 'required|date',
            'due_date'          => 'required|date',
            'rent_amount'       => 'required|numeric|min:0',
            'water_amount'      => 'required|numeric|min:0',
            'electricity_amount'=> 'required|numeric|min:0',
            'service_fee_amount'=> 'required|numeric|min:0',
            'discount_amount'   => 'required|numeric|min:0',
            'previous_balance'  => 'required|numeric|min:0',
            'notes'             => 'nullable|string',
        ]);

        $existing = Invoice::where('contract_id', $validated['contract_id'])
            ->whereYear('invoice_month', substr($validated['invoice_month'], 0, 4))
            ->whereMonth('invoice_month', substr($validated['invoice_month'], 5, 2))
            ->where('status', 'paid')
            ->first();

        if ($existing) {
            $contract = RentalContract::with(['tenant', 'room'])->find($validated['contract_id']);
            $label    = optional($contract->tenant)->name . ' — ' . __('app.common.room') . ' ' . optional($contract->room)->room_number;
            return back()->withInput()->withErrors([
                'contract_id' => __('app.invoices.already_paid', ['label' => $label]),
            ]);
        }

        $validated['invoice_number'] = Invoice::generateInvoiceNumber();
        $validated['total_amount']   = $validated['rent_amount']
            + $validated['water_amount']
            + $validated['electricity_amount']
            + $validated['service_fee_amount']
            - $validated['discount_amount']
            + $validated['previous_balance'];
        $validated['paid_amount'] = 0;
        $validated['status']      = 'unpaid';

        DB::transaction(function () use ($validated) {
            $invoice = Invoice::create($validated);

            $items = [];
            if ($validated['rent_amount'] > 0) {
                $items[] = ['type' => 'rent', 'description' => 'Monthly Rent', 'quantity' => 1, 'unit_price' => $validated['rent_amount'], 'amount' => $validated['rent_amount']];
            }
            if ($validated['water_amount'] > 0) {
                $items[] = ['type' => 'water', 'description' => 'Water Charges', 'quantity' => 1, 'unit_price' => $validated['water_amount'], 'amount' => $validated['water_amount']];
            }
            if ($validated['electricity_amount'] > 0) {
                $items[] = ['type' => 'electricity', 'description' => 'Electricity Charges', 'quantity' => 1, 'unit_price' => $validated['electricity_amount'], 'amount' => $validated['electricity_amount']];
            }
            if ($validated['service_fee_amount'] > 0) {
                $items[] = ['type' => 'service_fee', 'description' => 'Service Fees', 'quantity' => 1, 'unit_price' => $validated['service_fee_amount'], 'amount' => $validated['service_fee_amount']];
            }
            if ($validated['discount_amount'] > 0) {
                $items[] = ['type' => 'discount', 'description' => 'Discount', 'quantity' => 1, 'unit_price' => $validated['discount_amount'], 'amount' => -$validated['discount_amount']];
            }
            if ($validated['previous_balance'] > 0) {
                $items[] = ['type' => 'previous_balance', 'description' => 'Previous Outstanding Balance', 'quantity' => 1, 'unit_price' => $validated['previous_balance'], 'amount' => $validated['previous_balance']];
            }

            if (!empty($items)) {
                $invoice->items()->createMany($items);
            }
        });

        $invoice = Invoice::with(['contract.tenant', 'contract.room'])->where('invoice_number', $validated['invoice_number'])->first();
        app(TelegramService::class)->notifyAdmin(
            "🧾 <b>New Invoice Created</b>\n" .
            "Invoice #: {$validated['invoice_number']}\n" .
            "Tenant: " . optional(optional($invoice->contract)->tenant)->name . "\n" .
            "Room: " . optional(optional($invoice->contract)->room)->room_number . "\n" .
            "Total: $" . number_format($validated['total_amount'], 2) . "\n" .
            "Due: " . \Carbon\Carbon::parse($validated['due_date'])->format('d M Y')
        );

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['contract.room.building', 'contract.tenant', 'items', 'payments']);
        return view('invoices.show', compact('invoice'));
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['contract.room.building', 'contract.tenant', 'items', 'payments']);
        return view('invoices.print', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $contracts = RentalContract::with(['room', 'tenant'])->where('status', 'active')->get();
        return view('invoices.edit', compact('invoice', 'contracts'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'due_date'          => 'required|date',
            'discount_amount'   => 'required|numeric|min:0',
            'notes'             => 'nullable|string',
            'status'            => 'required|in:unpaid,partial,paid,cancelled',
        ]);

        $invoice->update($validated);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->payments()->exists()) {
            return back()->with('error', 'Cannot delete invoice with recorded payments.');
        }

        $invoice->deactivate();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RentalContract;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['contract.tenant', 'contract.room.building', 'invoice']);

        if ($request->filled('month')) {
            $query->whereYear('payment_date', substr($request->month, 0, 4))
                  ->whereMonth('payment_date', substr($request->month, 5, 2));
        }
        if ($request->filled('status')) {
            $query->whereHas('invoice', fn($q) => $q->where('status', $request->status));
        }
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        $payments  = $query->latest()->paginate(15)->withQueryString();
        $totalPaid = Payment::whereMonth('payment_date', now()->month)->sum('amount');

        return view('payments.index', compact('payments', 'totalPaid'));
    }

    public function create(Request $request)
    {
        $invoices = Invoice::with(['contract.room.building', 'contract.tenant'])
            ->whereIn('status', ['unpaid', 'partial'])
            ->get();
        $selectedInvoice = $request->invoice_id ? Invoice::with(['contract.tenant'])->find($request->invoice_id) : null;

        return view('payments.create', compact('invoices', 'selectedInvoice'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id'       => 'required|exists:invoices,id',
            'amount'           => 'required|numeric|min:0.01',
            'payment_date'     => 'required|date',
            'payment_method'   => 'required|in:cash,bank_transfer,online,check',
            'reference_number' => 'nullable|string|max:255',
            'notes'            => 'nullable|string',
        ]);

        $payment = null;
        $invoiceRef = null;

        DB::transaction(function () use ($validated, &$payment, &$invoiceRef) {
            $invoice = Invoice::find($validated['invoice_id']);
            $validated['contract_id'] = $invoice->contract_id;
            $validated['received_by'] = auth()->id();

            $payment    = Payment::create($validated);
            $invoiceRef = $invoice;

            $invoice->paid_amount += $validated['amount'];
            $invoice->status = $invoice->paid_amount >= $invoice->total_amount ? 'paid' : 'partial';
            $invoice->save();
        });

        $payment->load(['contract.tenant', 'contract.room']);
        app(TelegramService::class)->notifyAdmin(
            "💳 <b>Payment Received</b>\n" .
            "Tenant: " . optional(optional($payment->contract)->tenant)->name . "\n" .
            "Room: " . optional(optional($payment->contract)->room)->room_number . "\n" .
            "Amount: $" . number_format($payment->amount, 2) . "\n" .
            "Method: {$payment->payment_method}\n" .
            "Invoice status: {$invoiceRef->status}"
        );

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['contract.room.building', 'contract.tenant', 'invoice', 'receiver']);
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'payment_date'     => 'required|date',
            'payment_method'   => 'required|in:cash,bank_transfer,online,check',
            'reference_number' => 'nullable|string|max:255',
            'notes'            => 'nullable|string',
        ]);

        $payment->update($validated);

        return redirect()->route('payments.show', $payment)->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $invoice = $payment->invoice;
            $payment->deactivate();

            if ($invoice) {
                $invoice->paid_amount = max(0, $invoice->paid_amount - $payment->amount);
                $invoice->status = $invoice->paid_amount >= $invoice->total_amount ? 'paid'
                    : ($invoice->paid_amount > 0 ? 'partial' : 'unpaid');
                $invoice->save();
            }
        });

        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }
}

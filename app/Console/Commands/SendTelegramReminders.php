<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\RentalContract;
use App\Services\TelegramService;
use Illuminate\Console\Command;

class SendTelegramReminders extends Command
{
    protected $signature   = 'telegram:reminders';
    protected $description = 'Send invoice payment reminders and contract expiry alerts via Telegram';

    public function handle(TelegramService $telegram): void
    {
        if (!$telegram->isConfigured()) {
            $this->warn('Telegram bot token not configured. Skipping.');
            return;
        }

        $this->sendOverdueAlert($telegram);
        $this->sendDueSoonAlert($telegram);
        $this->sendExpiringContractsAlert($telegram);

        $this->info('Telegram reminders sent.');
    }

    private function sendOverdueAlert(TelegramService $telegram): void
    {
        $count = Invoice::whereIn('status', ['unpaid', 'partial'])
            ->where('due_date', '<', today())
            ->count();

        if ($count === 0) return;

        $total = Invoice::whereIn('status', ['unpaid', 'partial'])
            ->where('due_date', '<', today())
            ->selectRaw('SUM(total_amount - paid_amount) as bal')
            ->value('bal');

        $telegram->notifyAdmin(
            "⚠️ <b>Overdue Invoice Alert</b>\n\n" .
            "You have <b>{$count}</b> overdue invoice(s) with a total outstanding balance of <b>$" . number_format($total, 2) . "</b>.\n\n" .
            "Use /overdue to see details."
        );
    }

    private function sendDueSoonAlert(TelegramService $telegram): void
    {
        $invoices = Invoice::with(['contract.tenant', 'contract.room'])
            ->whereIn('status', ['unpaid', 'partial'])
            ->whereBetween('due_date', [today(), today()->addDays(3)])
            ->get();

        if ($invoices->isEmpty()) return;

        $lines = ["📅 <b>Invoices Due in 3 Days</b>\n"];
        foreach ($invoices as $inv) {
            $tenant = optional(optional($inv->contract)->tenant)->name ?? 'N/A';
            $room   = optional(optional($inv->contract)->room)->room_number ?? 'N/A';
            $bal    = $inv->total_amount - $inv->paid_amount;
            $lines[] = "• {$tenant} (Rm {$room}) — $" . number_format($bal, 2) . " due " . $inv->due_date->format('d M');
        }

        $telegram->notifyAdmin(implode("\n", $lines));
    }

    private function sendExpiringContractsAlert(TelegramService $telegram): void
    {
        $contracts = RentalContract::with(['tenant', 'room'])
            ->where('status', 'active')
            ->whereBetween('end_date', [today(), today()->addDays(30)])
            ->get();

        if ($contracts->isEmpty()) return;

        $lines = ["📋 <b>Contracts Expiring in 30 Days</b>\n"];
        foreach ($contracts as $c) {
            $tenant = optional($c->tenant)->name ?? 'N/A';
            $room   = optional($c->room)->room_number ?? 'N/A';
            $days   = today()->diffInDays($c->end_date);
            $lines[] = "• {$tenant} (Rm {$room}) — expires in {$days} day(s) on " . $c->end_date->format('d M Y');
        }

        $telegram->notifyAdmin(implode("\n", $lines));
    }
}

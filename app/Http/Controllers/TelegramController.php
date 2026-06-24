<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use App\Models\RentalContract;
use App\Models\Room;
use App\Models\Tenant;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class TelegramController extends Controller
{
    public function __construct(private TelegramService $telegram) {}

    // ──────────────────────────────────────────────
    // Admin setup page
    // ──────────────────────────────────────────────
    public function index()
    {
        $botInfo     = $this->telegram->isConfigured() ? $this->telegram->getMe() : [];
        $webhookInfo = $this->telegram->isConfigured() ? $this->telegram->getWebhookInfo() : [];

        return view('telegram.index', compact('botInfo', 'webhookInfo'));
    }

    public function setWebhook(Request $request)
    {
        $url    = url('/telegram/webhook');
        $result = $this->telegram->setWebhook($url);

        $msg = ($result['ok'] ?? false)
            ? 'Webhook set successfully to: ' . $url
            : 'Failed: ' . ($result['description'] ?? 'Unknown error');

        return back()->with($result['ok'] ?? false ? 'success' : 'error', $msg);
    }

    public function deleteWebhook()
    {
        $result = $this->telegram->deleteWebhook();
        $ok = $result['ok'] ?? false;
        return back()->with($ok ? 'success' : 'error', $ok ? 'Webhook removed.' : 'Failed to remove webhook.');
    }

    public function sendTest()
    {
        $ok = $this->telegram->notifyAdmin("✅ <b>Test notification</b>\nYour Rental Management bot is working correctly!");
        return back()->with($ok ? 'success' : 'error', $ok ? 'Test message sent!' : 'Failed. Check your TELEGRAM_ADMIN_CHAT_ID.');
    }

    // ──────────────────────────────────────────────
    // Webhook – handle incoming Telegram updates
    // ──────────────────────────────────────────────
    public function webhook(Request $request)
    {
        $update  = $request->all();
        $message = $update['message'] ?? null;

        if (!$message) return response('ok');

        $chatId   = $message['chat']['id']  ?? null;
        $text     = trim($message['text']   ?? '');
        $username = $message['from']['first_name'] ?? 'User';
        $command  = strtolower(explode('@', explode(' ', $text)[0])[0]);

        // Always respond to /start so any user can get their chat ID
        if ($command === '/start') {
            $this->telegram->sendMessage($chatId,
                "👋 Hello <b>{$username}</b>!\n\n" .
                "Your Chat ID is: <code>{$chatId}</code>\n\n" .
                "Add this to your <code>TELEGRAM_ADMIN_CHAT_ID</code> in <code>.env</code> to receive admin notifications.\n\n" .
                "Use /help to see available commands."
            );
            return response('ok');
        }

        // Restrict all other commands to admin
        $adminId = config('services.telegram.admin_chat_id');
        if ((string) $chatId !== (string) $adminId) {
            $this->telegram->sendMessage($chatId, "⛔ You are not authorised to use this bot.");
            return response('ok');
        }

        match ($command) {
            '/help'        => $this->cmdHelp($chatId),
            '/rooms'       => $this->cmdRooms($chatId),
            '/invoices'    => $this->cmdInvoices($chatId),
            '/overdue'     => $this->cmdOverdue($chatId),
            '/maintenance' => $this->cmdMaintenance($chatId),
            '/tenants'     => $this->cmdTenants($chatId),
            '/today'       => $this->cmdToday($chatId),
            default        => $this->telegram->sendMessage($chatId, "❓ Unknown command. Use /help for the list."),
        };

        return response('ok');
    }

    // ──────────────────────────────────────────────
    // Command handlers
    // ──────────────────────────────────────────────
    private function cmdHelp(int|string $chatId): void
    {
        $this->telegram->sendMessage($chatId,
            "📋 <b>Available Commands</b>\n\n" .
            "/rooms — Room occupancy overview\n" .
            "/invoices — Unpaid invoices summary\n" .
            "/overdue — Overdue invoices list\n" .
            "/maintenance — Pending maintenance requests\n" .
            "/tenants — Active tenants count\n" .
            "/today — Today's activity summary\n" .
            "/help — Show this message"
        );
    }

    private function cmdRooms(int|string $chatId): void
    {
        $total       = Room::count();
        $available   = Room::where('status', 'available')->count();
        $occupied    = Room::where('status', 'occupied')->count();
        $maintenance = Room::where('status', 'maintenance')->count();
        $inactive    = Room::where('status', 'inactive')->count();
        $rate        = $total > 0 ? round($occupied / $total * 100) : 0;

        $this->telegram->sendMessage($chatId,
            "🏠 <b>Room Status</b>\n\n" .
            "📊 Occupancy Rate: <b>{$rate}%</b>\n\n" .
            "✅ Available: {$available}\n" .
            "🔴 Occupied: {$occupied}\n" .
            "🔧 Maintenance: {$maintenance}\n" .
            "⛔ Inactive: {$inactive}\n" .
            "📦 Total: {$total}"
        );
    }

    private function cmdInvoices(int|string $chatId): void
    {
        $unpaid  = Invoice::where('status', 'unpaid')->count();
        $partial = Invoice::where('status', 'partial')->count();
        $unpaidAmt  = Invoice::where('status', 'unpaid')->sum('total_amount');
        $partialBal = Invoice::where('status', 'partial')->selectRaw('SUM(total_amount - paid_amount) as bal')->value('bal');

        $this->telegram->sendMessage($chatId,
            "📄 <b>Invoices Summary</b>\n\n" .
            "🔴 Unpaid: {$unpaid} (total $" . number_format($unpaidAmt, 2) . ")\n" .
            "🟡 Partial: {$partial} (balance $" . number_format($partialBal, 2) . ")\n\n" .
            "💰 Total outstanding: $" . number_format($unpaidAmt + $partialBal, 2)
        );
    }

    private function cmdOverdue(int|string $chatId): void
    {
        $invoices = Invoice::with(['contract.tenant', 'contract.room'])
            ->whereIn('status', ['unpaid', 'partial'])
            ->where('due_date', '<', today())
            ->orderBy('due_date')
            ->take(10)
            ->get();

        if ($invoices->isEmpty()) {
            $this->telegram->sendMessage($chatId, "✅ No overdue invoices!");
            return;
        }

        $lines = ["⚠️ <b>Overdue Invoices</b>\n"];
        foreach ($invoices as $inv) {
            $tenant = optional(optional($inv->contract)->tenant)->name ?? 'N/A';
            $room   = optional(optional($inv->contract)->room)->room_number ?? 'N/A';
            $days   = today()->diffInDays($inv->due_date);
            $bal    = $inv->total_amount - $inv->paid_amount;
            $lines[] = "• {$tenant} (Rm {$room}) — $" . number_format($bal, 2) . " — {$days}d overdue";
        }

        if (Invoice::whereIn('status', ['unpaid', 'partial'])->where('due_date', '<', today())->count() > 10) {
            $lines[] = "\n<i>Showing 10 of " . Invoice::whereIn('status', ['unpaid', 'partial'])->where('due_date', '<', today())->count() . " overdue invoices.</i>";
        }

        $this->telegram->sendMessage($chatId, implode("\n", $lines));
    }

    private function cmdMaintenance(int|string $chatId): void
    {
        $pending    = MaintenanceRequest::where('status', 'pending')->count();
        $inProgress = MaintenanceRequest::where('status', 'in_progress')->count();
        $urgent     = MaintenanceRequest::where('status', 'pending')->where('priority', 'urgent')->count();

        $recent = MaintenanceRequest::with('room')
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderByRaw("FIELD(priority,'urgent','high','medium','low')")
            ->take(5)
            ->get();

        $lines = ["🔧 <b>Maintenance</b>\n",
            "🔴 Pending: {$pending}" . ($urgent > 0 ? " (⚡ {$urgent} urgent)" : ""),
            "🟡 In Progress: {$inProgress}\n",
        ];

        foreach ($recent as $req) {
            $room = optional($req->room)->room_number ?? 'N/A';
            $lines[] = "• [{$req->priority}] Rm {$room} — {$req->title}";
        }

        $this->telegram->sendMessage($chatId, implode("\n", $lines));
    }

    private function cmdTenants(int|string $chatId): void
    {
        $total   = Tenant::count();
        $active  = RentalContract::where('status', 'active')->distinct('tenant_id')->count('tenant_id');
        $expiring = RentalContract::where('status', 'active')
            ->whereBetween('end_date', [today(), today()->addDays(30)])
            ->count();

        $this->telegram->sendMessage($chatId,
            "👥 <b>Tenants</b>\n\n" .
            "📋 Total registered: {$total}\n" .
            "✅ Active contracts: {$active}\n" .
            ($expiring > 0 ? "⚠️ Expiring in 30 days: {$expiring}" : "✅ No contracts expiring soon")
        );
    }

    private function cmdToday(int|string $chatId): void
    {
        $newContracts   = RentalContract::whereDate('created_at', today())->count();
        $newPayments    = \App\Models\Payment::whereDate('payment_date', today())->count();
        $todayIncome    = \App\Models\Payment::whereDate('payment_date', today())->sum('amount');
        $newMaintenance = MaintenanceRequest::whereDate('created_at', today())->count();
        $dueTodayCount  = Invoice::where('due_date', today())->whereIn('status', ['unpaid', 'partial'])->count();

        $this->telegram->sendMessage($chatId,
            "📅 <b>Today's Summary</b> (" . today()->format('d M Y') . ")\n\n" .
            "📝 New contracts: {$newContracts}\n" .
            "💳 Payments received: {$newPayments} ($" . number_format($todayIncome, 2) . ")\n" .
            "🔧 New maintenance requests: {$newMaintenance}\n" .
            ($dueTodayCount > 0 ? "⚠️ Invoices due today: {$dueTodayCount}" : "✅ No invoices due today")
        );
    }
}

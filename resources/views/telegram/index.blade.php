<x-app-layout>
@section('title', 'Telegram Bot Setup')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-800"><i class="fa-brands fa-telegram text-sky-500 mr-2"></i>Telegram Bot</h2>
    </div>

    @if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">{{ session('error') }}</div>
    @endif

    {{-- Bot Status --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Bot Status</h3>
        @if(!config('services.telegram.bot_token'))
        <div class="flex items-center gap-2 text-red-600 text-sm mb-4">
            <span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span>
            <span>Bot token not configured. Add <code class="bg-gray-100 px-1 rounded">TELEGRAM_BOT_TOKEN</code> to your <code class="bg-gray-100 px-1 rounded">.env</code> file.</span>
        </div>
        @else
            @php $bot = $botInfo['result'] ?? null; @endphp
            @if($bot)
            <div class="flex items-center gap-3 mb-4">
                <span class="w-2.5 h-2.5 rounded-full bg-green-500 inline-block"></span>
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $bot['first_name'] }}</p>
                    <p class="text-xs text-gray-500">@{{ $bot['username'] }}</p>
                </div>
            </div>
            @else
            <div class="flex items-center gap-2 text-red-600 text-sm mb-4">
                <span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span>
                <span>Could not connect to Telegram. Check your bot token.</span>
            </div>
            @endif
        @endif

        {{-- Admin Chat ID --}}
        <div class="border-t border-gray-100 pt-4 mt-2">
            <p class="text-sm font-medium text-gray-700 mb-1">Admin Chat ID</p>
            @if(config('services.telegram.admin_chat_id'))
            <p class="text-sm text-green-700 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-green-500 inline-block"></span>
                Configured: <code class="bg-gray-100 px-1 rounded">{{ config('services.telegram.admin_chat_id') }}</code>
            </p>
            @else
            <p class="text-sm text-amber-700 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                Not set. Start a chat with your bot and send <code class="bg-gray-100 px-1 rounded">/start</code> to get your Chat ID, then add it to <code class="bg-gray-100 px-1 rounded">TELEGRAM_ADMIN_CHAT_ID</code> in <code class="bg-gray-100 px-1 rounded">.env</code>.
            </p>
            @endif
        </div>
    </div>

    {{-- Webhook --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Webhook</h3>
        @php $webhook = $webhookInfo['result'] ?? null; $webhookUrl = $webhook['url'] ?? ''; @endphp
        <p class="text-xs text-gray-500 mb-4">The webhook URL Telegram will call when messages are sent to your bot.</p>

        @if($webhookUrl)
        <div class="flex items-center gap-2 text-green-700 text-sm mb-3">
            <span class="w-2.5 h-2.5 rounded-full bg-green-500 inline-block"></span>
            Active: <code class="bg-gray-100 px-1 rounded text-xs break-all">{{ $webhookUrl }}</code>
        </div>
        @else
        <div class="flex items-center gap-2 text-amber-700 text-sm mb-3">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
            No webhook set. Bot commands will not work.
        </div>
        @endif

        <div class="flex gap-3 flex-wrap">
            <form action="{{ route('telegram.set-webhook') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                    <i class="fa fa-link mr-1"></i>Set Webhook ({{ url('/telegram/webhook') }})
                </button>
            </form>
            @if($webhookUrl)
            <form action="{{ route('telegram.delete-webhook') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">
                    <i class="fa fa-unlink mr-1"></i>Remove Webhook
                </button>
            </form>
            @endif
        </div>

        <p class="text-xs text-gray-400 mt-3">⚠️ Webhook only works on HTTPS URLs. On local development use <a href="https://ngrok.com" target="_blank" class="underline">ngrok</a> or deploy to a server first.</p>
    </div>

    {{-- Test --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Test Notification</h3>
        <p class="text-xs text-gray-500 mb-4">Send a test message to the admin chat to verify everything is working.</p>
        <form action="{{ route('telegram.send-test') }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 @if(!config('services.telegram.admin_chat_id') || !config('services.telegram.bot_token')) opacity-50 cursor-not-allowed @endif"
                @if(!config('services.telegram.admin_chat_id') || !config('services.telegram.bot_token')) disabled @endif>
                <i class="fa fa-paper-plane mr-1"></i>Send Test Message
            </button>
        </form>
    </div>

    {{-- Commands Reference --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Bot Commands</h3>
        <div class="space-y-2 text-sm">
            @foreach([
                ['/start', 'Get your Chat ID (anyone can use this)'],
                ['/help', 'List all commands'],
                ['/rooms', 'Room occupancy overview'],
                ['/invoices', 'Unpaid invoices summary'],
                ['/overdue', 'List overdue invoices'],
                ['/maintenance', 'Pending maintenance requests'],
                ['/tenants', 'Active tenants & expiring contracts'],
                ['/today', "Today's activity summary"],
            ] as [$cmd, $desc])
            <div class="flex items-start gap-3">
                <code class="bg-gray-100 px-2 py-0.5 rounded text-sky-700 text-xs shrink-0">{{ $cmd }}</code>
                <span class="text-gray-600">{{ $desc }}</span>
            </div>
            @endforeach
        </div>

        <div class="mt-4 pt-4 border-t border-gray-100">
            <p class="text-xs font-semibold text-gray-600 mb-2">Scheduled Reminders (daily at 8:00 AM)</p>
            <ul class="text-xs text-gray-500 space-y-1 list-disc ml-4">
                <li>Overdue invoice alerts</li>
                <li>Invoices due within 3 days</li>
                <li>Contracts expiring within 30 days</li>
            </ul>
            <p class="text-xs text-gray-400 mt-2">Make sure your server's cron job runs: <code class="bg-gray-100 px-1 rounded">* * * * * php /path/to/artisan schedule:run</code></p>
        </div>
    </div>
</div>
</x-app-layout>

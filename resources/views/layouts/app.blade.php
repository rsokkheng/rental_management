<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('app.dashboard.title')) | {{ config('app.name', 'Rental Management') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@400;500;600;700&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Noto Sans Khmer', 'Noto Sans SC', 'Inter', sans-serif; }
        .sidebar-link.active { background-color: rgba(255,255,255,0.1); }
        .sidebar-link:hover  { background-color: rgba(255,255,255,0.08); }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

<div class="flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    <aside class="w-60 bg-gray-900 text-gray-300 flex flex-col flex-shrink-0 overflow-y-auto">
        <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-700">
            <i class="fa fa-building text-blue-400 text-lg"></i>
            <span class="text-white font-bold text-sm tracking-tight">Rental Manager</span>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-0.5 text-sm">

            <a href="{{ route('dashboard') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-gauge-high w-4 text-center"></i>{{ __('app.nav.dashboard') }}
            </a>

            <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('app.nav.property') }}</div>

            <a href="{{ route('buildings.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('buildings.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-building w-4 text-center"></i>{{ __('app.nav.buildings') }}
            </a>
            <a href="{{ route('room-types.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('room-types.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-layer-group w-4 text-center"></i>{{ __('app.nav.room_types') }}
            </a>
            <a href="{{ route('rooms.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('rooms.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-door-open w-4 text-center"></i>{{ __('app.nav.rooms') }}
            </a>

            <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('app.nav.tenants_contracts') }}</div>

            <a href="{{ route('tenants.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('tenants.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-users w-4 text-center"></i>{{ __('app.nav.tenants') }}
            </a>
            <a href="{{ route('contracts.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('contracts.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-file-contract w-4 text-center"></i>{{ __('app.nav.contracts') }}
            </a>
            <a href="{{ route('occupancy.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('occupancy.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-key w-4 text-center"></i>{{ __('app.nav.occupancy') }}
            </a>

            <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('app.nav.billing') }}</div>

            <a href="{{ route('utility-rates.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('utility-rates.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-bolt w-4 text-center"></i>{{ __('app.nav.utility_rates') }}
            </a>
            <a href="{{ route('meter-readings.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('meter-readings.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-gauge w-4 text-center"></i>{{ __('app.nav.meter_readings') }}
            </a>
            <a href="{{ route('service-fees.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('service-fees.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-tags w-4 text-center"></i>{{ __('app.nav.service_fees') }}
            </a>
            <a href="{{ route('invoices.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('invoices.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-file-invoice-dollar w-4 text-center"></i>{{ __('app.nav.invoices') }}
            </a>
            <a href="{{ route('payments.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('payments.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-credit-card w-4 text-center"></i>{{ __('app.nav.payments') }}
            </a>

            <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('app.nav.operations') }}</div>

            <a href="{{ route('maintenance.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('maintenance.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-wrench w-4 text-center"></i>{{ __('app.nav.maintenance') }}
            </a>
            <a href="{{ route('reports.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-chart-bar w-4 text-center"></i>{{ __('app.nav.reports') }}
            </a>

            @if(auth()->user()->isAdmin())
            <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('app.nav.administration') }}</div>
            <a href="{{ route('users.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('users.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa fa-shield-halved w-4 text-center"></i>{{ __('app.nav.users_roles') }}
            </a>
            <a href="{{ route('telegram.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('telegram.*') ? 'active text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fa-brands fa-telegram w-4 text-center"></i>Telegram Bot
            </a>
            @endif
        </nav>

        <div class="px-5 py-3 border-t border-gray-700 text-xs text-gray-500">
            &copy; {{ now()->year }} Rental Mgmt
        </div>
    </aside>

    {{-- Right side --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        {{-- Top navbar --}}
        <header class="bg-white border-b border-gray-200 h-14 flex items-center justify-between px-6 flex-shrink-0 z-10">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <i class="fa fa-calendar-day text-gray-400"></i>
                <span>{{ now()->format('D, d M Y') }}</span>
            </div>

            <div class="flex items-center gap-3">

                {{-- Language Switcher --}}
                <div class="flex items-center gap-1 border border-gray-200 rounded-lg p-0.5">
                    @foreach(['km' => '🇰🇭', 'en' => '🇬🇧', 'zh' => '🇨🇳'] as $locale => $flag)
                    <a href="{{ route('locale.switch', $locale) }}"
                       class="flex items-center gap-1 px-2 py-1 rounded text-xs font-medium transition-colors
                              {{ app()->getLocale() === $locale ? 'bg-blue-600 text-white' : 'text-gray-500 hover:bg-gray-100' }}">
                        <span>{{ $flag }}</span>
                        <span>{{ __('app.lang.'.$locale) }}</span>
                    </a>
                    @endforeach
                </div>

                {{-- User Dropdown --}}
                <div class="relative">
                    <button onclick="this.nextElementSibling.classList.toggle('hidden')"
                            class="flex items-center gap-2 text-sm hover:bg-gray-50 px-3 py-1.5 rounded-lg transition-colors">
                        <div class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <span class="font-medium text-gray-700">{{ auth()->user()->name }}</span>
                        <i class="fa fa-chevron-down text-xs text-gray-400"></i>
                    </button>
                    <div class="hidden absolute right-0 top-full mt-1 w-48 bg-white border border-gray-200 rounded-xl shadow-lg py-1 z-50">
                        <div class="px-4 py-2 text-xs text-gray-500 border-b border-gray-100">{{ ucfirst(auth()->user()->role ?? '') }}</div>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fa fa-user-circle text-gray-400 w-4"></i>{{ __('app.common.profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                <i class="fa fa-sign-out-alt w-4"></i>{{ __('app.common.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-6">

            @if(session('success'))
            <div class="mb-4 flex items-center gap-2 bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3 rounded-xl">
                <i class="fa fa-check-circle text-green-500 flex-shrink-0"></i>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="mb-4 flex items-center gap-2 bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded-xl">
                <i class="fa fa-exclamation-circle text-red-500 flex-shrink-0"></i>
                {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded-xl">
                <div class="flex items-center gap-2 font-medium mb-1">
                    <i class="fa fa-exclamation-triangle text-red-500"></i>
                    {{ __('app.common.please_fix_errors') }}
                </div>
                <ul class="list-disc list-inside space-y-0.5 mt-1">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{ $slot }}

        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>

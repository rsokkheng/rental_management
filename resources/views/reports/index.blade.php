<x-app-layout>
@section('title', 'Reports')
<div class="space-y-4">
    <h2 class="text-lg font-semibold text-gray-800">Reports</h2>

    @php
    $reports = [
        ['title'=>'Monthly Income','desc'=>'Revenue breakdown by month for a selected year.','route'=>'reports.monthly-income','icon'=>'fa-chart-line','color'=>'emerald'],
        ['title'=>'Unpaid Invoices','desc'=>'List of all unpaid and overdue invoices.','route'=>'reports.unpaid-invoices','icon'=>'fa-exclamation-triangle','color'=>'red'],
        ['title'=>'Utility Usage','desc'=>'Water and electricity usage by month.','route'=>'reports.utility-usage','icon'=>'fa-tachometer-alt','color'=>'sky'],
        ['title'=>'Room Status','desc'=>'Overview of occupied vs available rooms.','route'=>'reports.room-status','icon'=>'fa-door-open','color'=>'blue'],
        ['title'=>'Tenant Report','desc'=>'Full list of tenants with contract details.','route'=>'reports.tenants','icon'=>'fa-users','color'=>'violet'],
        ['title'=>'Payment Report','desc'=>'Payments received within a date range.','route'=>'reports.payments','icon'=>'fa-money-bill','color'=>'amber'],
    ];
    $colorMap = [
        'emerald'=>['border'=>'border-emerald-400','bg'=>'bg-emerald-100','text'=>'text-emerald-600'],
        'red'=>['border'=>'border-red-400','bg'=>'bg-red-100','text'=>'text-red-600'],
        'sky'=>['border'=>'border-sky-400','bg'=>'bg-sky-100','text'=>'text-sky-600'],
        'blue'=>['border'=>'border-blue-400','bg'=>'bg-blue-100','text'=>'text-blue-600'],
        'violet'=>['border'=>'border-violet-400','bg'=>'bg-violet-100','text'=>'text-violet-600'],
        'amber'=>['border'=>'border-amber-400','bg'=>'bg-amber-100','text'=>'text-amber-600'],
    ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($reports as $report)
        @php $c = $colorMap[$report['color']] @endphp
        <a href="{{ route($report['route']) }}" class="bg-white rounded-xl shadow-sm p-5 border-l-4 {{ $c['border'] }} hover:shadow-md transition-shadow block">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-9 h-9 rounded-full {{ $c['bg'] }} flex items-center justify-center">
                    <i class="fa {{ $report['icon'] }} {{ $c['text'] }} text-sm"></i>
                </div>
                <h3 class="font-semibold text-gray-800">{{ $report['title'] }}</h3>
            </div>
            <p class="text-sm text-gray-500">{{ $report['desc'] }}</p>
        </a>
        @endforeach
    </div>
</div>
</x-app-layout>

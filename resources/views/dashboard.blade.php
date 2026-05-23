@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Production Command')
@section('page-subtitle', 'Live Operations Overview')

@section('header-actions')
<div class="flex items-center gap-4">
  <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10">
    <span class="live-dot"></span>
    <span class="text-xs font-semibold text-slate-400">Live</span>
  </div>
  <div class="relative">
    <button id="notification-toggle" type="button" class="btn-icon" aria-expanded="false" aria-label="Notifications">
      <svg class="w-5 h-5 text-slate-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
      @if($notifications->count())
      <span class="notification-badge">{{ $notifications->count() }}</span>
      @endif
    </button>
    <div id="notification-dropdown" class="notification-dropdown hidden w-80 bg-slate-950/95 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl py-3 text-sm text-slate-200">
      <div class="px-4 pb-3 border-b border-white/10">
        <div class="flex items-center justify-between gap-3">
          <div>
            <div class="text-xs uppercase tracking-[0.24em] text-slate-500 font-semibold">Notifications</div>
            <div class="text-sm font-semibold text-white">{{ $notifications->count() }} new alerts</div>
          </div>
          <a href="{{ route('orders.index') }}" class="text-xs text-teal hover:text-white">View all</a>
        </div>
      </div>
      <div class="max-h-72 overflow-y-auto py-2">
        @foreach($notifications as $notification)
        <a href="{{ $notification['url'] }}" class="block px-4 py-3 hover:bg-white/5 transition-colors rounded-2xl">
          <div class="text-sm leading-6">{{ $notification['message'] }}</div>
          <div class="text-[11px] text-slate-500 mt-1">{{ $notification['time'] }}</div>
        </a>
        @endforeach
      </div>
    </div>
  </div>
  @if(auth()->user()->isManager())
  <form method="POST" action="{{ route('scheduler.run') }}">
    @csrf
    <button type="submit" class="btn-primary">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
      Run Scheduler
    </button>
  </form>
  @endif
</div>
@endsection

@push('styles')
<style>
  .btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    color: #fff;
    position: relative;
  }
  .btn-icon:hover {
    background: rgba(255,255,255,0.12);
  }
  .notification-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    min-width: 18px;
    height: 18px;
    border-radius: 999px;
    background: #2dd4bf;
    color: #0f172a;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 700;
    padding: 0 5px;
  }
  .notification-dropdown {
    z-index: 50;
  }
</style>
@endpush

@section('content')

{{-- KPI Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 stagger">

  <div class="stat-card fade-up">
    <div>
      <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-2">Total Orders</div>
      <div class="text-4xl font-bold text-white leading-none">{{ $stats['total_orders'] }}</div>
      <div class="text-xs text-slate-500 mt-2">All time</div>
    </div>
    <div class="stat-icon" style="background:rgba(45,212,191,0.12); border:1px solid rgba(45,212,191,0.2);">
      <svg class="w-6 h-6 text-teal" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
    </div>
  </div>

  <div class="stat-card fade-up">
    <div>
      <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-2">In Progress</div>
      <div class="text-4xl font-bold text-white leading-none">{{ $stats['scheduled_orders'] }}</div>
      <div class="text-xs mt-2"><span class="text-teal font-semibold">Active</span></div>
    </div>
    <div class="stat-icon" style="background:rgba(167,139,250,0.12); border:1px solid rgba(167,139,250,0.2);">
      <svg class="w-6 h-6 text-violet" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
    </div>
  </div>

  <div class="stat-card fade-up">
    <div>
      <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-2">Active Machines</div>
      <div class="text-4xl font-bold text-white leading-none">{{ $stats['active_machines'] }}</div>
      <div class="text-xs text-slate-500 mt-2">Operational</div>
    </div>
    <div class="stat-icon" style="background:rgba(251,191,36,0.12); border:1px solid rgba(251,191,36,0.2);">
      <svg class="w-6 h-6 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
    </div>
  </div>

  <div class="stat-card fade-up">
    <div>
      <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-2">Overdue</div>
      <div class="text-4xl font-bold leading-none {{ $stats['overdue_orders'] > 0 ? 'text-rose-400' : 'text-white' }}">{{ $stats['overdue_orders'] }}</div>
      <div class="text-xs mt-2">
        @if($stats['overdue_orders'] > 0)
          <span class="text-rose-400 font-semibold">Needs attention</span>
        @else
          <span class="text-emerald-400 font-semibold">All on track</span>
        @endif
      </div>
    </div>
    <div class="stat-icon" style="background:rgba(251,113,133,0.12); border:1px solid rgba(251,113,133,0.2);">
      <svg class="w-6 h-6 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
    </div>
  </div>

</div>

{{-- Charts Row --}}
<div class="grid lg:grid-cols-3 gap-5 mt-5">

  {{-- Area Chart --}}
  <div class="card lg:col-span-2">
    <div class="card-body-lg">
      <div class="flex items-center justify-between mb-6">
        <div>
          <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-1">7-Day Trend</div>
          <div class="text-lg font-bold text-white">Production Volume</div>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full" style="background:var(--c-teal);box-shadow:0 0 8px var(--c-teal)"></span>
          <span class="text-xs font-medium text-slate-400">Orders</span>
        </div>
      </div>
      <div id="chart-trend" class="chart-wrap"></div>
    </div>
  </div>

  {{-- Fleet Donut --}}
  <div class="card">
    <div class="card-body-lg">
      <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-1">Fleet Status</div>
      <div class="text-lg font-bold text-white mb-6">Machine Overview</div>
      <div id="chart-fleet" class="chart-wrap"></div>
      <div class="mt-6 space-y-4">
        @foreach($machineUtilization->take(4) as $m)
        <div>
          <div class="flex justify-between text-xs mb-1.5">
            <span class="font-medium text-slate-300">{{ $m->name }}</span>
            <span class="font-semibold text-teal">{{ $m->health_score }}%</span>
          </div>
          <div class="progress-bar">
            <div class="progress-fill" style="width:{{ $m->health_score }}%"></div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>

</div>

{{-- Orders Table --}}
<div class="card mt-5">
  <div class="flex items-center justify-between px-8 py-5 border-b border-white/5">
    <div>
      <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-1">Current Queue</div>
      <div class="text-lg font-bold text-white">Priority Orders</div>
    </div>
    <a href="{{ route('orders.index') }}" class="btn-ghost text-sm">
      View all
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </a>
  </div>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Product</th>
          <th>Qty</th>
          <th>Status</th>
          <th class="text-right">Due Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentOrders->take(7) as $order)
        <tr>
          <td>
            <span class="font-semibold text-teal">{{ $order->order_number }}</span>
          </td>
          <td>
            <div class="font-medium text-white">{{ optional(optional($order->productSize)->product)->name ?? '—' }}</div>
            <div class="text-[11px] text-slate-500">{{ $order->productSize->size_label ?? '' }}</div>
          </td>
          <td>
            <span class="font-medium text-white">{{ number_format($order->quantity_required) }}</span>
          </td>
          <td>
            @if($order->status === 'pending')
              <span class="badge badge-gold">Pending</span>
            @elseif($order->status === 'in_progress')
              <span class="badge badge-teal">In Progress</span>
            @else
              <span class="badge badge-green">{{ ucfirst($order->status) }}</span>
            @endif
          </td>
          <td class="text-right">
            <span class="{{ $order->isOverdue() ? 'text-rose-400 font-semibold' : 'text-slate-400' }}">
              {{ optional($order->due_date)->format('M d, Y') ?? '—' }}
            </span>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center py-16 text-slate-600">No orders found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
(function() {
  const tealColor  = '#2dd4bf';
  const violetColor = '#a78bfa';
  const bgColor    = 'transparent';

  // Trend chart
  const trendData = @json($productionTrends);
  new ApexCharts(document.querySelector('#chart-trend'), {
    series: [{ name: 'Orders', data: trendData.map(d => d.count) }],
    chart:  { type: 'area', height: 240, toolbar: { show: false }, zoom: { enabled: false }, background: bgColor, foreColor: '#64748b', animations: { enabled: true, easing: 'easeinout', speed: 1200 } },
    colors: [tealColor],
    dataLabels: { enabled: false },
    stroke: { curve: 'smooth', width: 2.5 },
    fill: {
      type: 'gradient',
      gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0, colorStops: [
        { offset: 0, color: tealColor, opacity: 0.35 },
        { offset: 100, color: tealColor, opacity: 0 }
      ]}
    },
    grid: { borderColor: 'rgba(255,255,255,0.04)', strokeDashArray: 4, padding: { left: 0, right: 0 } },
    xaxis: { categories: trendData.map(d => d.date), axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { fontSize: '11px' } } },
    yaxis: { show: false },
    tooltip: { theme: 'dark' }
  }).render();

  // Fleet donut
  new ApexCharts(document.querySelector('#chart-fleet'), {
    series: [44, 55, 13],
    chart: { type: 'donut', height: 180, background: bgColor, foreColor: '#64748b' },
    labels: ['Active', 'Idle', 'Maintenance'],
    colors: [tealColor, '#334155', violetColor],
    plotOptions: { pie: { donut: { size: '75%', labels: { show: true, total: { show: true, label: 'Fleet', color: '#94a3b8', fontSize: '12px', formatter: () => '85%' }, value: { color: '#fff', fontSize: '20px', fontWeight: 700 } } } } },
    legend: { show: false },
    dataLabels: { enabled: false },
    stroke: { show: false },
    tooltip: { theme: 'dark' }
  }).render();
  const notificationButton = document.getElementById('notification-toggle');
  const notificationDropdown = document.getElementById('notification-dropdown');
  if (notificationButton && notificationDropdown) {
    notificationButton.addEventListener('click', function(event) {
      event.stopPropagation();
      notificationDropdown.classList.toggle('hidden');
    });
    document.addEventListener('click', function() {
      notificationDropdown.classList.add('hidden');
    });
    notificationDropdown.addEventListener('click', function(event) {
      event.stopPropagation();
    });
  }})();
</script>
@endpush

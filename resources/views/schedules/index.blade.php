@extends('layouts.app')
@section('title', 'Timeline')
@section('page-title', 'Production Timeline')
@section('page-subtitle', 'Machine Schedule & Job Flow')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/frappe-gantt/dist/frappe-gantt.css">
<style>
  .gantt .bar { fill: #2dd4bf; }
  .gantt .bar-progress { fill: #0d9488; }
  .gantt .bar-label { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 11px; fill: #fff; font-weight: 600; }
  .gantt .grid-header { fill: rgba(14,21,37,0.8); }
  .gantt .grid-row:nth-child(odd) { fill: rgba(255,255,255,0.01); }
  .gantt-container { overflow: visible !important; }
  svg.gantt { overflow: visible; }
</style>
@endpush

@section('content')
<div class="space-y-5">

  {{-- Gantt --}}
  <div class="card card-body-lg">
    <div class="flex items-center justify-between mb-6">
      <div>
        <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-1">Visual Timeline</div>
        <div class="text-lg font-bold text-white">Gantt Chart</div>
      </div>
      <div class="flex items-center gap-2">
        <button onclick="setView('Day')"   class="btn-ghost py-1.5 px-3 text-xs" id="btn-day">Day</button>
        <button onclick="setView('Week')"  class="btn-ghost py-1.5 px-3 text-xs" id="btn-week">Week</button>
        <button onclick="setView('Month')" class="btn-ghost py-1.5 px-3 text-xs" id="btn-month">Month</button>
      </div>
    </div>
    <div id="gantt-wrap" class="overflow-x-auto"></div>
  </div>

  {{-- Filters --}}
  <form method="GET" class="card card-body flex flex-wrap items-center gap-6">
    <div class="flex items-center gap-3">
      <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
      <select name="machine_id" class="form-input !w-auto !py-2 !px-3">
        <option value="" class="bg-slate-900">All Machines</option>
        @foreach($machines as $m)
          <option value="{{ $m->id }}" {{ request('machine_id') == $m->id ? 'selected' : '' }} class="bg-slate-900">{{ $m->name }}</option>
        @endforeach
      </select>
    </div>
    <select name="status" class="form-input !w-auto !py-2 !px-3">
      <option value="" class="bg-slate-900">All Statuses</option>
      @foreach(['scheduled','in_progress','completed'] as $s)
        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }} class="bg-slate-900">{{ ucfirst(str_replace('_',' ',$s)) }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn-primary !py-2 !px-4 text-xs">Apply</button>
    @if(request()->anyFilled(['machine_id','status']))
      <a href="{{ route('schedules.index') }}" class="text-xs text-slate-500 hover:text-teal transition-colors">Reset</a>
    @endif
  </form>

  {{-- Table --}}
  <div class="card">
    <div class="overflow-x-auto">
      <table class="data-table">
        <thead>
          <tr>
            <th>Machine</th>
            <th>Order</th>
            <th>Window</th>
            <th>Status</th>
            <th class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($schedules as $schedule)
          <tr>
            <td>
              <div class="font-semibold text-white">{{ $schedule->machine->name }}</div>
              <div class="text-[11px] text-violet font-mono">{{ $schedule->machine->machine_code }}</div>
            </td>
            <td>
              <div class="font-medium text-teal">{{ optional($schedule->productionOrder)->order_number ?? '—' }}</div>
              <div class="text-[11px] text-slate-500">{{ optional(optional(optional($schedule->productionOrder)->productSize)->product)->name ?? '' }}</div>
            </td>
            <td>
              <div class="text-sm font-medium text-white">{{ $schedule->start_time->format('H:i') }} – {{ $schedule->end_time->format('H:i') }}</div>
              <div class="text-[11px] text-slate-500">{{ $schedule->start_time->format('M j, Y') }}</div>
            </td>
            <td>
              @if($schedule->status === 'in_progress')
                <span class="badge badge-teal"><span class="live-dot w-1.5 h-1.5"></span>In Progress</span>
              @elseif($schedule->status === 'completed')
                <span class="badge badge-green">Completed</span>
              @else
                <span class="badge badge-violet">Scheduled</span>
              @endif
            </td>
            <td class="text-right">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('schedules.edit', $schedule) }}" class="btn-ghost py-1.5 px-3 text-xs">Edit</a>
                <form method="POST" action="{{ route('schedules.destroy', $schedule) }}" onsubmit="return confirm('Delete this schedule?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn-ghost py-1.5 px-3 text-xs hover:!text-rose-400">Delete</button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="5" class="text-center py-20 text-slate-600 text-sm">No schedule entries found</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($schedules->hasPages())
    <div class="px-8 py-5 border-t border-white/5">{{ $schedules->links() }}</div>
    @endif
  </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/frappe-gantt/dist/frappe-gantt.js"></script>
<script>
(function() {
  const rawTasks = @json($allSchedules);
  const tasks = rawTasks.map(s => ({
    id: String(s.id),
    name: s.production_order ? s.production_order.order_number : 'Maintenance',
    start: s.start_time.substring(0, 10),
    end: s.end_time.substring(0, 10),
    progress: s.status === 'completed' ? 100 : (s.status === 'in_progress' ? 50 : 0),
    custom_class: ''
  }));

  let gantt;
  if (tasks.length > 0) {
    gantt = new Gantt('#gantt-wrap', tasks, {
      view_mode: 'Week',
      bar_height: 28,
      bar_corner_radius: 6,
      padding: 16,
      date_format: 'YYYY-MM-DD',
      custom_popup_html: t => `<div class="p-4 rounded-xl bg-slate-900 border border-white/10 text-sm text-white shadow-2xl"><strong class="text-teal">${t.name}</strong><br><span class="text-slate-400 text-xs">${t.start} — ${t.end}</span></div>`
    });
  } else {
    document.getElementById('gantt-wrap').innerHTML = '<p class="text-slate-600 text-sm py-12 text-center">No schedule data available</p>';
  }

  window.setView = function(mode) { if (gantt) gantt.change_view_mode(mode); };
})();
</script>
@endpush

@extends('layouts.app')
@section('title', 'Order ' . $order->order_number)
@section('page-title', $order->order_number)
@section('page-subtitle', 'Detailed view of production order and its scheduling status')

@section('header-actions')
    @if(auth()->user()->isManager())
        @if($order->status === 'pending')
        <form method="POST" action="{{ route('scheduler.scheduleOne') }}" class="inline">
            @csrf <input type="hidden" name="order_id" value="{{ $order->id }}">
            <button type="submit" class="btn-success">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Auto-Schedule Now
            </button>
        </form>
        @endif
        <a href="{{ route('orders.edit', $order) }}" class="btn-secondary">Edit Order</a>
    @endif
@endsection

@section('content')
<div class="space-y-6">
    {{-- Status Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Order Status</p>
            <span class="badge badge-{{ str_replace('_', '-', $order->status) }} capitalize">{{ str_replace('_', ' ', $order->status) }}</span>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Priority</p>
            <span class="badge badge-{{ $order->priority }} capitalize">{{ $order->priority }}</span>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Target Quantity</p>
            <p class="text-2xl font-bold text-white">{{ number_format($order->quantity_required) }}</p>
            <p class="text-xs text-gray-500">{{ number_format($order->quantity_produced) }} units produced</p>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Target Due Date</p>
            <p class="text-base font-bold {{ $order->isOverdue() ? 'text-red-400' : 'text-white' }}">
                {{ optional($order->due_date)->format('M d, Y') ?? 'No due date' }}
            </p>
            <p class="text-xs {{ $order->isOverdue() ? 'text-red-500' : 'text-gray-500' }} uppercase font-bold">
                {{ $order->due_date ? ($order->isOverdue() ? 'Overdue' : $order->due_date->diffForHumans()) : 'No due date set' }}
            </p>
        </div>
    </div>

    {{-- Progress --}}
    @if($order->quantity_produced > 0 || $order->status === 'in_progress')
    <div class="card p-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Production Completion Progress</h3>
            <span class="text-lg font-bold text-violet-400">{{ $order->progress_percentage }}%</span>
        </div>
        <div class="h-4 bg-gray-800 rounded-full overflow-hidden shadow-inner">
            <div class="h-full rounded-full transition-all duration-1000" 
                 style="width: {{ $order->progress_percentage }}%; background: linear-gradient(90deg, #8b5cf6, #6366f1); box-shadow: 0 0 15px rgba(139,92,246,0.5);"></div>
        </div>
    </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Metadata --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="card p-6">
                <h3 class="font-semibold text-white mb-4 border-b border-gray-800 pb-2">Specification Details</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-xs font-semibold text-gray-500 uppercase">Product Model</dt>
                        <dd class="text-sm text-gray-200 font-medium mt-1">{{ optional(optional($order->productSize)->product)->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-gray-500 uppercase">Size Variant</dt>
                        <dd class="mt-1"><span class="badge badge-normal font-bold">{{ optional($order->productSize)->size_label ?? '—' }}</span></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-gray-500 uppercase">Reference SKU</dt>
                        <dd class="text-xs text-gray-400 font-mono mt-1">{{ optional(optional($order->productSize)->product)->sku ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-gray-500 uppercase">Created By</dt>
                        <dd class="text-sm text-gray-300 mt-1">{{ optional($order->creator)->name ?? 'System' }}</dd>
                    </div>
                </dl>
            </div>

            @if($order->notes)
            <div class="card p-6">
                <h3 class="text-xs font-semibold text-gray-500 uppercase mb-3">Workflow Notes</h3>
                <p class="text-sm text-gray-400 leading-relaxed italic">"{{ $order->notes }}"</p>
            </div>
            @endif
        </div>

        {{-- Assigned Schedules --}}
        <div class="lg:col-span-2">
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-800">
                    <h3 class="font-semibold text-white">Machine Assignments</h3>
                </div>
                <div class="p-4 space-y-3">
                    @forelse($order->schedules as $schedule)
                    <div class="bg-gray-800/40 border border-gray-700/50 rounded-xl p-4 hover:border-violet-500/30 transition-colors">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-gray-700 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-white">{{ $schedule->machine->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $schedule->machine->machine_code }}</p>
                                </div>
                            </div>
                            <span class="badge badge-{{ str_replace('_', '-', $schedule->status) }} capitalize">{{ str_replace('_', ' ', $schedule->status) }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-[11px] font-mono">
                            <div class="text-gray-500">
                                <span class="text-gray-600 block mb-0.5 uppercase tracking-tighter">Start Time</span>
                                <span class="text-gray-300">{{ $schedule->start_time->format('M d, H:i') }}</span>
                            </div>
                            <div class="text-gray-500">
                                <span class="text-gray-600 block mb-0.5 uppercase tracking-tighter">End Time</span>
                                <span class="text-gray-300">{{ $schedule->end_time->format('M d, H:i') }}</span>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-gray-800/50 flex justify-between items-center">
                            <span class="text-xs text-gray-500">Duration: <span class="text-violet-400 font-bold">{{ $schedule->duration_hours }} hours</span></span>
                            @if(auth()->user()->isManager())
                            <a href="{{ route('schedules.edit', $schedule) }}" class="text-[10px] uppercase font-bold text-gray-500 hover:text-white transition-colors">Modify Assignment</a>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10 text-gray-600 italic">
                        <p class="mb-4">This order has not been assigned to a machine yet.</p>
                        @if(auth()->user()->isManager() && $order->status === 'pending')
                        <form method="POST" action="{{ route('scheduler.scheduleOne') }}">
                            @csrf <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <button type="submit" class="btn-primary px-6">Auto-Schedule Assignment</button>
                        </form>
                        @endif
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

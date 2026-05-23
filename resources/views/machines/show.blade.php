@extends('layouts.app')
@section('title', $machine->name)
@section('page-title', $machine->name)
@section('page-subtitle', $machine->machine_code . ' · ' . $machine->location)

@section('header-actions')
    <a href="{{ route('machines.edit', $machine) }}" class="btn-secondary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        Edit Machine
    </a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Info Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Current Status</p>
            <span class="badge badge-{{ $machine->status }} capitalize">{{ $machine->status }}</span>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Production Capacity</p>
            <p class="text-2xl font-bold text-white">{{ number_format($machine->capacity_per_hour) }}</p>
            <p class="text-xs text-gray-500">units / hour</p>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Scheduled Jobs</p>
            <p class="text-2xl font-bold text-white">{{ $schedules->total() }}</p>
            <p class="text-xs text-gray-500">assignments</p>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Machine Location</p>
            <p class="text-base font-bold text-white truncate">{{ $machine->location ?? '—' }}</p>
            <p class="text-xs text-gray-500">facility area</p>
        </div>
    </div>

    @if($machine->description)
    <div class="card p-6">
        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-3">Machine Description</h3>
        <p class="text-gray-300 leading-relaxed">{{ $machine->description }}</p>
    </div>
    @endif

    {{-- Schedule History --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
            <h2 class="font-semibold text-white">Assignment History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Product / Size</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50">
                    @forelse($schedules as $s)
                    <tr>
                        <td>
                            <a href="{{ route('orders.show', $s->productionOrder) }}" class="font-mono text-xs text-violet-400 font-semibold">
                                {{ $s->productionOrder->order_number ?? '—' }}
                            </a>
                        </td>
                        <td>
                            <span class="text-gray-200 font-medium">{{ optional(optional($s->productionOrder->productSize)->product)->name ?? '—' }}</span>
                            <span class="ml-2 text-xs bg-gray-800 text-gray-400 px-2 py-0.5 rounded font-bold">
                                {{ optional($s->productionOrder->productSize)->size_label }}
                            </span>
                        </td>
                        <td class="text-gray-400 text-xs font-mono">{{ $s->start_time->format('M d, H:i') }}</td>
                        <td class="text-gray-400 text-xs font-mono">{{ $s->end_time->format('M d, H:i') }}</td>
                        <td>
                            <span class="badge badge-{{ str_replace('_','-',$s->status) }} capitalize">
                                {{ str_replace('_', ' ', $s->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-600 italic">No production assignments found for this machine.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($schedules->hasPages())
        <div class="px-6 py-4 border-t border-gray-800">{{ $schedules->links() }}</div>
        @endif
    </div>
</div>
@endsection

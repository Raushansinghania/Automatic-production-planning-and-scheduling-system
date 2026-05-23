@extends('layouts.app')
@section('title', 'Production Orders')
@section('page-title', 'Production Orders')
@section('page-subtitle', 'Manage and track all production requirements')

@section('header-actions')
    <a href="{{ route('orders.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        New Order
    </a>
@endsection

@section('content')
<div class="space-y-4">

    {{-- Filters --}}
    <form method="GET" class="card p-4 flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search order number..."
               class="form-input" style="min-width:200px;width:auto;">

        <select name="status" class="form-select" style="width:auto;">
            <option value="">All Statuses</option>
            @foreach($statuses as $s)
            <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>
                {{ ucfirst(str_replace('_',' ',$s)) }}
            </option>
            @endforeach
        </select>

        <select name="priority" class="form-select" style="width:auto;">
            <option value="">All Priorities</option>
            @foreach($priorities as $p)
            <option value="{{ $p }}" {{ request('priority')===$p?'selected':'' }}>{{ ucfirst($p) }}</option>
            @endforeach
        </select>

        <button type="submit"
                class="px-4 py-2.5 text-sm font-medium text-violet-400 rounded-xl border border-violet-500/40 hover:bg-violet-500/10 transition-colors">
            Apply Filter
        </button>
        @if(request()->anyFilled(['search','status','priority']))
        <a href="{{ route('orders.index') }}"
           class="px-4 py-2.5 text-sm text-gray-500 hover:text-gray-300 transition-colors">
            Clear
        </a>
        @endif
    </form>

    {{-- Table --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Product / Size</th>
                        <th>Qty</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50">
                    @forelse($orders as $order)
                    <tr style="{{ $order->isOverdue() ? 'border-left:3px solid #ef4444;' : '' }}">
                        <td>
                            <a href="{{ route('orders.show', $order) }}"
                               class="font-mono text-xs text-violet-400 hover:text-violet-300 transition-colors font-semibold">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td>
                            <span class="text-gray-200 font-medium text-sm">
                                {{ optional(optional($order->productSize)->product)->name ?? '—' }}
                            </span>
                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-gray-800 text-gray-400">
                                {{ optional($order->productSize)->size_label ?? '—' }}
                            </span>
                        </td>
                        <td>
                            <span class="text-white font-bold">{{ number_format($order->quantity_required) }}</span>
                            @if($order->quantity_produced > 0)
                            <span class="text-xs text-gray-500 block">{{ $order->progress_percentage }}% done</span>
                            @endif
                        </td>
                        <td><span class="badge badge-{{ $order->priority }} capitalize">{{ $order->priority }}</span></td>
                        <td>
                            <span class="badge badge-{{ str_replace('_','-',$order->status) }} capitalize">
                                {{ str_replace('_', ' ', $order->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="text-xs {{ $order->isOverdue() ? 'text-red-400 font-bold' : 'text-gray-400' }}">
                                {{ optional($order->due_date)->format('M d, Y') ?? 'No due date' }}
                                @if($order->isOverdue()) <span class="ml-1">⚠</span> @endif
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('orders.show', $order) }}"
                                   class="px-3 py-1.5 text-xs font-medium text-violet-400 border border-violet-500/30 rounded-lg hover:bg-violet-500/10 transition-colors">
                                    View
                                </a>
                                @if(auth()->user()->isManager())
                                @if($order->status === 'pending')
                                <form method="POST" action="{{ route('scheduler.scheduleOne') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium text-emerald-400 border border-emerald-500/30 rounded-lg hover:bg-emerald-500/10 transition-colors">
                                        Schedule
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('orders.edit', $order) }}"
                                   class="px-3 py-1.5 text-xs font-medium text-gray-400 border border-gray-700 rounded-lg hover:bg-gray-700 transition-colors">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('orders.destroy', $order) }}"
                                      onsubmit="return confirm('Delete this order?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger px-3 py-1.5 text-xs">Del</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-14 text-gray-600">
                            <p class="text-lg mb-2">No production orders found</p>
                            <a href="{{ route('orders.create') }}" class="text-violet-400 hover:text-violet-300 text-sm font-medium">Create your first order →</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-gray-800">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

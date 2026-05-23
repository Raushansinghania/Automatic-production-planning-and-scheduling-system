@extends('layouts.app')
@section('title', $product->name . ' — Sizes')
@section('page-title', $product->name)
@section('page-subtitle', 'Manage size variants and stock levels for ' . $product->sku)

@section('header-actions')
    <a href="{{ route('products.index') }}" class="btn-secondary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Products
    </a>
    <a href="{{ route('products.sizes.create', $product) }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add New Size
    </a>
@endsection

@section('content')
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Size Label</th>
                    <th>Dimensions</th>
                    <th>Current Stock</th>
                    <th>Threshold</th>
                    <th>Inventory Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @forelse($sizes as $size)
                <tr>
                    <td>
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-bold bg-violet-500/15 text-violet-300 border border-violet-500/30">
                            {{ $size->size_label }}
                        </span>
                    </td>
                    <td class="text-gray-400 text-xs">
                        @if($size->length || $size->width || $size->height)
                            <span class="font-mono">{{ $size->length }} × {{ $size->width }} × {{ $size->height }} {{ $size->unit }}</span>
                        @else
                            <span class="italic text-gray-600">No dimensions set</span>
                        @endif
                    </td>
                    <td class="text-white font-bold text-base">{{ number_format($size->stock_quantity) }}</td>
                    <td class="text-gray-500 text-sm">{{ number_format($size->min_stock_level) }}</td>
                    <td>
                        @if($size->isLowStock())
                        <span class="badge badge-cancelled">⚠ Low Stock Alert</span>
                        @else
                        <span class="badge badge-completed">In Stock</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('products.sizes.edit', [$product, $size]) }}" 
                               class="px-3 py-1.5 text-xs font-medium text-gray-400 border border-gray-700 rounded-lg hover:bg-gray-700 transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('products.sizes.destroy', [$product, $size]) }}" 
                                  onsubmit="return confirm('Permanently delete size {{ $size->size_label }}?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger px-3 py-1.5 text-xs">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-14 text-gray-600">
                        <p class="text-lg mb-2">No sizes defined for this product</p>
                        <a href="{{ route('products.sizes.create', $product) }}" class="text-violet-400 hover:text-violet-300 text-sm font-medium">Add first size →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sizes->hasPages())
    <div class="px-6 py-4 border-t border-gray-800">{{ $sizes->links() }}</div>
    @endif
</div>
@endsection

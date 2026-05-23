@extends('layouts.app')
@section('title', $product->name)
@section('page-title', $product->name)
@section('page-subtitle', 'Product specification and size variant overview for ' . $product->sku)

@section('header-actions')
    <a href="{{ route('products.edit', $product) }}" class="btn-secondary">Edit Product</a>
    <a href="{{ route('products.sizes.create', $product) }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Size Variant
    </a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Info Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Inventory Status</p>
            <span class="badge {{ $product->is_active ? 'badge-active' : 'badge-offline' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Catalog Category</p>
            <p class="text-lg font-bold text-white truncate">{{ $product->category ?? 'Uncategorized' }}</p>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Unit of Measure</p>
            <p class="text-lg font-bold text-white uppercase">{{ $product->unit }}</p>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Size Count</p>
            <p class="text-lg font-bold text-white">{{ $product->sizes->count() }} Variants</p>
        </div>
    </div>

    @if($product->description)
    <div class="card p-6">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Product Description</h3>
        <p class="text-gray-300 leading-relaxed">{{ $product->description }}</p>
    </div>
    @endif

    {{-- Sizes Table --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
            <h2 class="font-semibold text-white">Size Variants & Stock</h2>
            <a href="{{ route('products.sizes.index', $product) }}" class="text-xs text-violet-400 font-bold hover:text-violet-300">Manage Sizes →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Size</th>
                        <th>Dimensions</th>
                        <th>Available Stock</th>
                        <th>Alert Threshold</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50">
                    @forelse($product->sizes as $size)
                    <tr>
                        <td><span class="badge badge-admin font-bold">{{ $size->size_label }}</span></td>
                        <td class="text-gray-500 font-mono text-xs">
                            @if($size->length) {{ $size->length }}×{{ $size->width }}×{{ $size->height }} {{ $size->unit }} @else — @endif
                        </td>
                        <td class="text-white font-bold">{{ number_format($size->stock_quantity) }}</td>
                        <td class="text-gray-600 text-xs">{{ number_format($size->min_stock_level) }}</td>
                        <td>
                            @if($size->isLowStock())
                            <span class="badge badge-cancelled">⚠ Low Stock</span>
                            @else
                            <span class="badge badge-completed">Healthy</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-10 text-gray-600 italic">No size variants defined for this product catalog entry.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

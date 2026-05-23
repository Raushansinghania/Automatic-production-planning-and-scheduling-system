@extends('layouts.app')
@section('title', 'Products')
@section('page-title', 'Products')
@section('page-subtitle', 'Manage your product catalog and size variants')

@section('header-actions')
    <a href="{{ route('products.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Product
    </a>
@endsection

@section('content')
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Sizes</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @forelse($products as $product)
                <tr>
                    <td>
                        <p class="font-semibold text-white text-sm">{{ $product->name }}</p>
                        @if($product->description)
                        <p class="text-xs text-gray-500 mt-0.5 max-w-xs truncate">{{ $product->description }}</p>
                        @endif
                    </td>
                    <td>
                        <span class="font-mono text-xs text-gray-400 bg-gray-800 px-2 py-1 rounded">{{ $product->sku }}</span>
                    </td>
                    <td class="text-gray-400 text-sm">{{ $product->category ?? '—' }}</td>
                    <td>
                        <a href="{{ route('products.sizes.index', $product) }}"
                           class="inline-flex items-center gap-1.5 text-violet-400 hover:text-violet-300 transition-colors font-semibold text-sm">
                            {{ $product->sizes_count }} sizes
                        </a>
                    </td>
                    <td>
                        <span class="badge {{ $product->is_active ? 'badge-active' : 'badge-offline' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('products.sizes.index', $product) }}"
                               class="px-3 py-1.5 text-xs font-medium text-violet-400 border border-violet-500/30 rounded-lg hover:bg-violet-500/10 transition-colors">
                                Sizes
                            </a>
                            <a href="{{ route('products.edit', $product) }}"
                               class="px-3 py-1.5 text-xs font-medium text-gray-400 border border-gray-700 rounded-lg hover:bg-gray-700 transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}"
                                  onsubmit="return confirm('Delete {{ $product->name }}? This will also delete all its sizes.')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger px-3 py-1.5 text-xs">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-14 text-gray-600">
                        <p class="text-lg mb-2">No products yet</p>
                        <a href="{{ route('products.create') }}" class="text-violet-400 hover:text-violet-300 text-sm font-medium">Add your first product →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="px-6 py-4 border-t border-gray-800">{{ $products->links() }}</div>
    @endif
</div>
@endsection

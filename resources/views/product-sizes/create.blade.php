@extends('layouts.app')
@section('title', 'Add Size — ' . $product->name)
@section('page-title', 'Add New Size')
@section('page-subtitle', 'Define a size variant for ' . $product->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('products.sizes.store', $product) }}" class="space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="form-label" for="size_label">Size Label <span class="text-red-400">*</span></label>
                    <input id="size_label" type="text" name="size_label" value="{{ old('size_label') }}" 
                           placeholder="e.g. XL, 42, Medium" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="unit">Dimension Unit</label>
                    <select id="unit" name="unit" class="form-select">
                        @foreach(['cm','mm','inches','kg','g'] as $u)
                        <option value="{{ $u }}">{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 grid grid-cols-3 gap-4">
                    <div>
                        <label class="form-label" for="length">Length</label>
                        <input id="length" type="number" step="0.01" name="length" value="{{ old('length') }}" 
                               placeholder="0.00" class="form-input">
                    </div>
                    <div>
                        <label class="form-label" for="width">Width</label>
                        <input id="width" type="number" step="0.01" name="width" value="{{ old('width') }}" 
                               placeholder="0.00" class="form-input">
                    </div>
                    <div>
                        <label class="form-label" for="height">Height</label>
                        <input id="height" type="number" step="0.01" name="height" value="{{ old('height') }}" 
                               placeholder="0.00" class="form-input">
                    </div>
                </div>
                <div>
                    <label class="form-label" for="stock_quantity">Initial Stock Level <span class="text-red-400">*</span></label>
                    <input id="stock_quantity" type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" 
                           min="0" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="min_stock_level">Min Stock (Alert) <span class="text-red-400">*</span></label>
                    <input id="min_stock_level" type="number" name="min_stock_level" value="{{ old('min_stock_level', 10) }}" 
                           min="0" class="form-input">
                    <p class="text-[10px] text-gray-600 mt-1 uppercase tracking-tight">System will trigger alert below this value</p>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Add Size Variant</button>
                <a href="{{ route('products.sizes.index', $product) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

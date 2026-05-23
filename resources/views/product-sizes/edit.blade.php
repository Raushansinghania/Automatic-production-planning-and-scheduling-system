@extends('layouts.app')
@section('title', 'Edit Size — ' . $size->size_label)
@section('page-title', 'Edit Size Variant')
@section('page-subtitle', $product->name . ' · Size ' . $size->size_label)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('products.sizes.update', [$product, $size]) }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="form-label">Size Label <span class="text-red-400">*</span></label>
                    <input type="text" name="size_label" value="{{ old('size_label', $size->size_label) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Dimension Unit</label>
                    <select name="unit" class="form-select">
                        @foreach(['cm','mm','inches','kg','g'] as $u)
                        <option value="{{ $u }}" {{ old('unit',$size->unit)===$u?'selected':'' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 grid grid-cols-3 gap-4">
                    <div>
                        <label class="form-label">Length</label>
                        <input type="number" step="0.01" name="length" value="{{ old('length', $size->length) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Width</label>
                        <input type="number" step="0.01" name="width" value="{{ old('width', $size->width) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Height</label>
                        <input type="number" step="0.01" name="height" value="{{ old('height', $size->height) }}" class="form-input">
                    </div>
                </div>
                <div>
                    <label class="form-label">Current Stock Level <span class="text-red-400">*</span></label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $size->stock_quantity) }}" min="0" class="form-input">
                </div>
                <div>
                    <label class="form-label">Min Stock (Alert) <span class="text-red-400">*</span></label>
                    <input type="number" name="min_stock_level" value="{{ old('min_stock_level', $size->min_stock_level) }}" min="0" class="form-input">
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('products.sizes.index', $product) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

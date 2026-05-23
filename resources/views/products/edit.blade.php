@extends('layouts.app')
@section('title', 'Edit — ' . $product->name)
@section('page-title', 'Edit Product')
@section('page-subtitle', $product->name . ' · ' . $product->sku)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="form-label">Product Name <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">SKU <span class="text-red-400">*</span></label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-input" style="font-family:'JetBrains Mono',monospace;">
                </div>
                <div>
                    <label class="form-label">Category</label>
                    <input type="text" name="category" value="{{ old('category', $product->category) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Unit of Measure <span class="text-red-400">*</span></label>
                    <select name="unit" class="form-select">
                        @foreach(['pcs' => 'Pieces (pcs)', 'pairs' => 'Pairs', 'sets' => 'Sets', 'kg' => 'Kilograms (kg)', 'meters' => 'Meters'] as $val => $label)
                        <option value="{{ $val }}" {{ old('unit', $product->unit)===$val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ $product->is_active?'selected':'' }}>Active</option>
                        <option value="0" {{ !$product->is_active?'selected':'' }}>Inactive</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-textarea">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('products.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

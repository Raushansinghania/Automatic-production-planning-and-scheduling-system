@extends('layouts.app')
@section('title', 'Add Product')
@section('page-title', 'Add New Product')
@section('page-subtitle', 'Define a new product in your catalog')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('products.store') }}" class="space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="form-label" for="name">Product Name <span class="text-red-400">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           class="form-input" placeholder="e.g. Classic T-Shirt">
                </div>
                <div>
                    <label class="form-label" for="sku">SKU / Code <span class="text-red-400">*</span></label>
                    <input id="sku" type="text" name="sku" value="{{ old('sku') }}"
                           class="form-input" placeholder="e.g. TSH-001"
                           style="font-family:'JetBrains Mono',monospace;">
                </div>
                <div>
                    <label class="form-label" for="category">Category</label>
                    <input id="category" type="text" name="category" value="{{ old('category') }}"
                           class="form-input" placeholder="e.g. Apparel">
                </div>
                <div>
                    <label class="form-label" for="unit">Unit of Measure <span class="text-red-400">*</span></label>
                    <select id="unit" name="unit" class="form-select">
                        @foreach(['pcs' => 'Pieces (pcs)', 'pairs' => 'Pairs', 'sets' => 'Sets', 'kg' => 'Kilograms (kg)', 'meters' => 'Meters'] as $val => $label)
                        <option value="{{ $val }}" {{ old('unit')===$val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="is_active">Status</label>
                    <select id="is_active" name="is_active" class="form-select">
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="form-textarea"
                              placeholder="Optional product description...">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Create Product</button>
                <a href="{{ route('products.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

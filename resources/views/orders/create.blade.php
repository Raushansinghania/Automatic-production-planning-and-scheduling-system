@extends('layouts.app')
@section('title', 'New Production Order')
@section('page-title', 'Create Order')
@section('page-subtitle', 'Enter a new production requirement into the system')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('orders.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="form-label" for="product_size_id">Select Product Variant <span class="text-red-400">*</span></label>
                <select name="product_size_id" id="product_size_id" class="form-select">
                    <option value="">Choose a product and size...</option>
                    @foreach($products as $product)
                    <optgroup label="{{ $product->name }} ({{ $product->sku }})">
                        @foreach($product->activeSizes as $size)
                        <option value="{{ $size->id }}" {{ old('product_size_id') == $size->id ? 'selected' : '' }}>
                            {{ $product->name }} — {{ $size->size_label }} (Stock: {{ number_format($size->stock_quantity) }})
                        </option>
                        @endforeach
                    </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="form-label" for="quantity_required">Quantity Needed <span class="text-red-400">*</span></label>
                    <input type="number" name="quantity_required" id="quantity_required" value="{{ old('quantity_required') }}" 
                           min="1" placeholder="e.g. 500" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="priority">Priority Level <span class="text-red-400">*</span></label>
                    <select name="priority" id="priority" class="form-select">
                        <option value="low" {{ old('priority')==='low'?'selected':'' }}>Low Priority</option>
                        <option value="normal" {{ old('priority','normal')==='normal'?'selected':'' }}>Normal Priority</option>
                        <option value="high" {{ old('priority')==='high'?'selected':'' }}>High Priority</option>
                        <option value="urgent" {{ old('priority')==='urgent'?'selected':'' }}>Urgent (Production Critical)</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="due_date">Production Due Date <span class="text-red-400">*</span></label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}" 
                           min="{{ now()->format('Y-m-d') }}" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label" for="notes">Production Notes</label>
                <textarea name="notes" id="notes" rows="3" placeholder="Special handling instructions, machine requirements, etc." 
                          class="form-textarea">{{ old('notes') }}</textarea>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Create Production Order</button>
                <a href="{{ route('orders.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

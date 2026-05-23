@extends('layouts.app')
@section('title', 'Edit Order — ' . $order->order_number)
@section('page-title', 'Edit Production Order')
@section('page-subtitle', $order->order_number . ' · ' . optional(optional($order->productSize)->product)->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('orders.update', $order) }}" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Product Variant <span class="text-red-400">*</span></label>
                <select name="product_size_id" class="form-select">
                    @foreach($products as $product)
                    <optgroup label="{{ $product->name }}">
                        @foreach($product->activeSizes as $size)
                        <option value="{{ $size->id }}" {{ old('product_size_id',$order->product_size_id)==$size->id?'selected':'' }}>
                            {{ $product->name }} — Size {{ $size->size_label }}
                        </option>
                        @endforeach
                    </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="form-label">Target Quantity <span class="text-red-400">*</span></label>
                    <input type="number" name="quantity_required" value="{{ old('quantity_required', $order->quantity_required) }}" min="1" class="form-input">
                </div>
                <div>
                    <label class="form-label">Produced Quantity</label>
                    <input type="number" name="quantity_produced" value="{{ old('quantity_produced', $order->quantity_produced) }}" min="0" class="form-input">
                </div>
                <div>
                    <label class="form-label">Priority Level <span class="text-red-400">*</span></label>
                    <select name="priority" class="form-select">
                        @foreach(['low','normal','high','urgent'] as $pv)
                        <option value="{{ $pv }}" {{ old('priority',$order->priority)===$pv?'selected':'' }}>{{ ucfirst($pv) }} Priority</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Overall Status <span class="text-red-400">*</span></label>
                    <select name="status" class="form-select">
                        @foreach(['pending','scheduled','in_progress','completed','cancelled'] as $sv)
                        <option value="{{ $sv }}" {{ old('status',$order->status)===$sv?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$sv)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Production Due Date <span class="text-red-400">*</span></label>
                    <input type="date" name="due_date" value="{{ old('due_date', optional($order->due_date)->format('Y-m-d')) }}" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Technical Notes</label>
                <textarea name="notes" rows="3" class="form-textarea">{{ old('notes', $order->notes) }}</textarea>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('orders.show', $order) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('page-title', 'Edit Material')

@section('content')
<div class="mx-8">
  <div class="max-w-2xl bg-white/5 p-6 rounded-xl">
    <form action="{{ route('materials.update', $material) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label class="block text-sm font-medium text-white mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name', $material->name) }}" class="w-full px-3 py-2 rounded bg-white/5 text-white" required>
        @error('name') <div class="text-rose-400 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium text-white mb-1">SKU</label>
        <input type="text" name="sku" value="{{ old('sku', $material->sku) }}" class="w-full px-3 py-2 rounded bg-white/5 text-white">
        @error('sku') <div class="text-rose-400 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="grid grid-cols-3 gap-4 mb-4">
        <div>
          <label class="block text-sm font-medium text-white mb-1">Unit</label>
          <input type="text" name="unit" value="{{ old('unit', $material->unit) }}" class="w-full px-3 py-2 rounded bg-white/5 text-white">
          @error('unit') <div class="text-rose-400 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium text-white mb-1">Stock Level</label>
          <input type="number" name="stock_level" value="{{ old('stock_level', $material->stock_level) }}" class="w-full px-3 py-2 rounded bg-white/5 text-white">
          @error('stock_level') <div class="text-rose-400 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium text-white mb-1">Min Stock</label>
          <input type="number" name="min_stock_level" value="{{ old('min_stock_level', $material->min_stock_level) }}" class="w-full px-3 py-2 rounded bg-white/5 text-white">
          @error('min_stock_level') <div class="text-rose-400 text-sm mt-1">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium text-white mb-1">Unit Cost</label>
        <input type="number" step="0.01" name="unit_cost" value="{{ old('unit_cost', $material->unit_cost) }}" class="w-full px-3 py-2 rounded bg-white/5 text-white">
        @error('unit_cost') <div class="text-rose-400 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-6">
        <label class="inline-flex items-center">
          <input type="checkbox" name="status" value="1" {{ old('status', $material->status) ? 'checked' : '' }} class="mr-2"> Active
        </label>
      </div>

      <div class="flex items-center gap-3">
        <button type="submit" class="btn">Save Changes</button>
        <a href="{{ route('materials.index') }}" class="text-sm text-slate-400 hover:underline">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection

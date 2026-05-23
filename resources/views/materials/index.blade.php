@extends('layouts.app')
@section('title', 'Inventory')
@section('page-title', 'Material Inventory')
@section('page-subtitle', 'Stock Levels & Raw Materials')

@section('header-actions')
  <a href="{{ route('materials.create') }}" class="btn-primary">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Add Material
  </a>
@endsection

@section('content')
<div class="card">
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Material</th>
          <th>SKU</th>
          <th>Stock Level</th>
          <th>Status</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($materials as $material)
        <tr>
          <td>
            <div class="font-semibold text-white">{{ $material->name }}</div>
            <div class="text-[11px] text-slate-500">{{ $material->unit }} unit</div>
          </td>
          <td><span class="font-mono text-violet text-xs">{{ $material->sku }}</span></td>
          <td>
            <div class="flex items-center gap-3">
              <div class="w-24 progress-bar">
                <div class="progress-fill" style="width:{{ min(($material->stock_level / max($material->min_stock_level * 2, 1)) * 100, 100) }}%"></div>
              </div>
              <span class="text-sm font-semibold text-white">{{ $material->stock_level }}</span>
            </div>
            <div class="text-[10px] text-slate-600 mt-1">Min: {{ $material->min_stock_level }}</div>
          </td>
          <td>
            @if($material->isOutOfStock())
              <span class="badge badge-rose">Out of Stock</span>
            @elseif($material->isLowStock())
              <span class="badge badge-gold">Low Stock</span>
            @else
              <span class="badge badge-teal">Sufficient</span>
            @endif
          </td>
          <td class="text-right">
            <div class="flex items-center justify-end gap-2">
              <a href="{{ route('materials.edit', $material) }}" class="btn-ghost py-1.5 px-3 text-xs">Edit</a>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center py-20 text-slate-600 text-sm">No materials registered yet</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($materials->hasPages())
  <div class="px-8 py-5 border-t border-white/5">{{ $materials->links() }}</div>
  @endif
</div>
@endsection

@extends('layouts.app')
@section('title', 'Add Machine')
@section('page-title', 'Add New Machine')
@section('page-subtitle', 'Configure a new machine for the production fleet')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('machines.store') }}" class="space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="form-label" for="name">Machine Name <span class="text-red-400">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" 
                           class="form-input" placeholder="e.g. Cutter Alpha">
                </div>
                <div>
                    <label class="form-label" for="machine_code">Machine Code <span class="text-red-400">*</span></label>
                    <input id="machine_code" type="text" name="machine_code" value="{{ old('machine_code') }}" 
                           class="form-input" placeholder="e.g. MCH-001" style="font-family:'JetBrains Mono',monospace;">
                </div>
                <div>
                    <label class="form-label" for="location">Location</label>
                    <input id="location" type="text" name="location" value="{{ old('location') }}" 
                           class="form-input" placeholder="e.g. Hall A">
                </div>
                <div>
                    <label class="form-label" for="capacity_per_hour">Capacity (units/hour) <span class="text-red-400">*</span></label>
                    <input id="capacity_per_hour" type="number" name="capacity_per_hour" value="{{ old('capacity_per_hour', 100) }}" 
                           min="1" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="status">Initial Status <span class="text-red-400">*</span></label>
                    <select id="status" name="status" class="form-select">
                        @foreach(['active','idle','maintenance','offline'] as $s)
                        <option value="{{ $s }}" {{ old('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description" rows="3" 
                              class="form-textarea" placeholder="Machine technical details...">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Add Machine</button>
                <a href="{{ route('machines.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

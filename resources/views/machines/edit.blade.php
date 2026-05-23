@extends('layouts.app')
@section('title', 'Edit — ' . $machine->name)
@section('page-title', 'Edit Machine')
@section('page-subtitle', $machine->name . ' · ' . $machine->machine_code)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('machines.update', $machine) }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="form-label">Machine Name <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $machine->name) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Machine Code <span class="text-red-400">*</span></label>
                    <input type="text" name="machine_code" value="{{ old('machine_code', $machine->machine_code) }}" 
                           class="form-input" style="font-family:'JetBrains Mono',monospace;">
                </div>
                <div>
                    <label class="form-label">Location</label>
                    <input type="text" name="location" value="{{ old('location', $machine->location) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Capacity (units/hour) <span class="text-red-400">*</span></label>
                    <input type="number" name="capacity_per_hour" value="{{ old('capacity_per_hour', $machine->capacity_per_hour) }}" 
                           min="1" class="form-input">
                </div>
                <div>
                    <label class="form-label">Status <span class="text-red-400">*</span></label>
                    <select name="status" class="form-select">
                        @foreach(['active','idle','maintenance','offline'] as $s)
                        <option value="{{ $s }}" {{ old('status',$machine->status)===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-textarea">{{ old('description', $machine->description) }}</textarea>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Update Machine</button>
                <a href="{{ route('machines.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

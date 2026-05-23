@extends('layouts.app')
@section('title', 'Edit Assignment')
@section('page-title', 'Modify Assignment')
@section('page-subtitle', 'Update machine allocation and time window')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('schedules.update', $schedule) }}" class="space-y-5">
            @csrf @method('PUT')
            
            <div class="card p-4 bg-gray-850/50 border-gray-700/50 mb-6">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-1">Production Target</p>
                <p class="text-base font-bold text-white">{{ optional(optional($schedule->productionOrder->productSize)->product)->name ?? '—' }} (Size {{ optional($schedule->productionOrder->productSize)->size_label ?? '—' }})</p>
                <p class="text-xs text-violet-400 font-mono mt-1">Order #{{ optional($schedule->productionOrder)->order_number }}</p>
            </div>

            <div>
                <label class="form-label">Assign to Machine <span class="text-red-400">*</span></label>
                <select name="machine_id" class="form-select">
                    @foreach($machines as $machine)
                    <option value="{{ $machine->id }}" {{ old('machine_id',$schedule->machine_id)==$machine->id?'selected':'' }}>
                        {{ $machine->name }} ({{ $machine->machine_code }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="form-label">Start Date & Time <span class="text-red-400">*</span></label>
                    <input type="datetime-local" name="start_time" value="{{ old('start_time', $schedule->start_time->format('Y-m-d\TH:i')) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">End Date & Time <span class="text-red-400">*</span></label>
                    <input type="datetime-local" name="end_time" value="{{ old('end_time', $schedule->end_time->format('Y-m-d\TH:i')) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Assignment Status <span class="text-red-400">*</span></label>
                    <select name="status" class="form-select">
                        @foreach(['scheduled','in_progress','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status',$schedule->status)===$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="form-label">Shift Notes / Instructions</label>
                <textarea name="notes" rows="3" placeholder="Additional instructions for the operator..." class="form-textarea">{{ old('notes', $schedule->notes) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Update Assignment</button>
                <a href="{{ route('schedules.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

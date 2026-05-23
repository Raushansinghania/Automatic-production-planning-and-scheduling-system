@extends('layouts.app')
@section('title', 'Request Leave')
@section('page-title', 'Apply for Leave')
@section('page-subtitle', 'Submit your leave request for manager approval')

@section('content')
<div class="max-w-3xl mx-auto rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_30px_80px_rgba(15,23,42,0.35)] backdrop-blur-xl">
    <form method="POST" action="{{ route('leave-requests.store') }}" class="space-y-6">
        @csrf
        <div>
            <label class="form-label">Leave Type</label>
            <select name="leave_type" class="form-select">
                @foreach(['sick','paid','unpaid','personal'] as $type)
                <option value="{{ $type }}" {{ old('leave_type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" value="{{ old('end_date', date('Y-m-d')) }}" class="form-input" required>
            </div>
        </div>
        <div>
            <label class="form-label">Reason</label>
            <textarea name="reason" rows="5" class="form-textarea" required>{{ old('reason') }}</textarea>
        </div>
        <div class="flex justify-end">
            <button class="btn-primary">Submit Request</button>
        </div>
    </form>
</div>
@endsection

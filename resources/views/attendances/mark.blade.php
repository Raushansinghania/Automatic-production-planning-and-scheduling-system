@extends('layouts.app')
@section('title', 'Mark Attendance')
@section('page-title', 'Mark Attendance')
@section('page-subtitle', 'Record daily attendance')

@section('content')
<div class="grid lg:grid-cols-3 gap-5 mb-5">
    <div class="card p-5">
        <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Attendance Action</div>
        <p class="text-lg text-white font-semibold">Mark status for today</p>
        <p class="text-sm text-slate-400 mt-2">Choose the employee and set their attendance state.</p>
        @if($selectedUser)
        <div class="mt-4 p-4 rounded-2xl bg-slate-950/70 border border-slate-700">
            <div class="text-sm uppercase tracking-[0.24em] text-slate-400 mb-2">Employee Details</div>
            <div class="font-semibold text-white text-lg">{{ $selectedUser->name }}</div>
            <div class="text-slate-400 text-sm">{{ ucfirst($selectedUser->role) }} · {{ $selectedUser->department ?? 'No department' }}</div>
            <div class="text-slate-400 text-sm">{{ $selectedUser->email }}</div>
            <div class="text-slate-400 text-sm">Shift: {{ $selectedUser->shift_label ?? 'Unassigned' }}</div>
        </div>
        @endif
    </div>
    <div class="card lg:col-span-2">
        <div class="card-body">
            <form method="POST" action="{{ route('attendances.store') }}">
                @csrf
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="form-label">Employee</label>
                        <select name="user_id" class="form-select">
                            @foreach(App\Models\User::whereIn('role', ['operator','manager'])->get() as $u)
                            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} — {{ $u->department ?? 'Unassigned' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Date</label>
                        <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class="form-input" />
                    </div>
                    <div>
                        <label class="form-label">Status</label>
                        <div class="space-y-2 mt-2">
                            <label class="inline-flex items-center gap-2 text-sm text-white">
                                <input type="radio" name="status" value="present" {{ old('status', 'present')==='present' ? 'checked' : '' }} class="form-radio" />
                                <span>✅ Present</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm text-white">
                                <input type="radio" name="status" value="absent" {{ old('status')==='absent' ? 'checked' : '' }} class="form-radio" />
                                <span>❌ Absent</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm text-white">
                                <input type="radio" name="status" value="half_day" {{ old('status')==='half_day' ? 'checked' : '' }} class="form-radio" />
                                <span>🌓 Half Day</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm text-white">
                                <input type="radio" name="status" value="on_leave" {{ old('status')==='on_leave' ? 'checked' : '' }} class="form-radio" />
                                <span>🟡 On Leave</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm text-white">
                                <input type="radio" name="status" value="late" {{ old('status')==='late' ? 'checked' : '' }} class="form-radio" />
                                <span>⏰ Late</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-textarea"></textarea>
                </div>
                <div class="mt-4">
                    <button class="btn-primary">Save Attendance</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

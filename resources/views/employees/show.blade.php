@extends('layouts.app')
@section('title', 'Employee Profile')
@section('page-title', $employee->name)
@section('page-subtitle', 'Employee attendance and performance details')

@section('header-actions')
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('employees.index') }}" class="btn-ghost">Back to Employees</a>
        @if(auth()->user()->isManager())
        <a href="{{ route('attendances.create', ['user_id' => $employee->id, 'date' => date('Y-m-d')]) }}" class="btn-primary">Mark Today's Attendance</a>
        @endif
    </div>
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-5 mb-5">
    <div class="card">
        <div class="card-body">
            <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Employee</div>
            <div class="text-2xl font-bold text-white">{{ $employee->name }}</div>
            <p class="text-sm text-slate-400 mt-2">{{ ucfirst($employee->role) }}</p>
            <p class="text-sm text-slate-400 mt-1">{{ $employee->department ?? 'No department assigned' }}</p>
            <p class="text-sm text-slate-400 mt-1">{{ $employee->email }}</p>
            <p class="text-sm text-slate-400">{{ $employee->phone ?? 'No phone number' }}</p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Shift Assignment</div>
            <div class="text-lg font-semibold text-white">{{ $employee->shift_label }} Shift</div>
            <p class="text-sm text-slate-400 mt-2">
                {{ $employee->shift_start ? $employee->shift_start->format('H:i') : 'TBD' }}
                &ndash;
                {{ $employee->shift_end ? $employee->shift_end->format('H:i') : 'TBD' }}
            </p>
            <p class="text-sm text-slate-400 mt-2">Last attendance: {{ $employee->last_attendance_at ? $employee->last_attendance_at->diffForHumans() : 'Not recorded' }}</p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Performance</div>
            <div class="text-3xl font-bold text-white">{{ $employee->computed_performance }}%</div>
            <div class="w-full h-3 bg-slate-800 rounded-full overflow-hidden mt-3">
                <div class="h-full rounded-full" style="width:{{ $employee->computed_performance }}%; background: linear-gradient(135deg, #2dd4bf, #0d9488);"></div>
            </div>
            <p class="text-sm text-slate-400 mt-2">Calculated from completed tasks and attendance status.</p>
        </div>
    </div>
</div>

<div class="grid gap-5 lg:grid-cols-3 mb-5">
    <div class="card p-5">
        <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Task Completion</div>
        <div class="text-3xl font-bold text-white">{{ $employee->task_completion_rate }}%</div>
        <p class="text-sm text-slate-400 mt-2">{{ $employee->completed_task_count }} completed of {{ $employee->assigned_task_count }} assigned</p>
    </div>
    <div class="card p-5">
        <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Attendance Impact</div>
        <div class="text-3xl font-bold text-white">{{ $employee->attendance_score }}%</div>
        <p class="text-sm text-slate-400 mt-2">Latest attendance status drives performance.</p>
    </div>
    <div class="card p-5">
        <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Work Speed</div>
        <div class="text-3xl font-bold text-white">{{ $employee->assigned_task_count ? round($employee->completed_task_count / $employee->assigned_task_count * 100) : 0 }}%</div>
        <p class="text-sm text-slate-400 mt-2">Task completion speed helps shape the score.</p>
    </div>
</div>

<div class="card overflow-hidden mb-5">
    <div class="card-body">
        <div class="flex items-center justify-between mb-4">
            <div>
                <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold">Assigned Work</div>
                <div class="text-lg font-bold text-white">Current tasks</div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Due</th>
                        <th>Priority</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50">
                    @forelse($assignedTasks as $task)
                    <tr>
                        <td class="font-semibold text-white">{{ $task->title }}</td>
                        <td>
                            <span class="badge badge-{{ $task->status === 'completed' ? 'teal' : ($task->status === 'in_progress' ? 'gold' : 'slate') }} capitalize">
                                {{ str_replace('_', ' ', $task->status) }}
                            </span>
                        </td>
                        <td>{{ optional($task->due_date)->format('M d, Y') ?? '—' }}</td>
                        <td><span class="badge badge-normal">{{ $task->priority }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-16 text-slate-600">No active tasks assigned.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="card-body">
        <div class="flex items-center justify-between mb-4">
            <div>
                <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold">Attendance History</div>
                <div class="text-lg font-bold text-white">Recent records</div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50">
                    @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->date->format('M d, Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $attendance->status === 'present' ? 'teal' : ($attendance->status === 'late' ? 'gold' : ($attendance->status === 'absent' ? 'rose' : 'violet')) }} capitalize">
                                {{ $attendance->status }}
                            </span>
                        </td>
                        <td>{{ $attendance->check_in ?? '—' }}</td>
                        <td>{{ $attendance->check_out ?? '—' }}</td>
                        <td class="text-slate-400">{{ $attendance->notes ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-16 text-slate-600">No attendance records yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

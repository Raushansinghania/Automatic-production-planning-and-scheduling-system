@extends('layouts.app')
@section('title', 'Employee Management')
@section('page-title', 'Employee Management')
@section('page-subtitle', 'Track staff attendance, shifts, and performance')

@section('header-actions')
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('dashboard') }}" class="btn-ghost">Back to Dashboard</a>
        @if(auth()->user()->isManager())
        <a href="{{ route('attendances.create') }}" class="btn-primary">Mark Attendance</a>
        @endif
    </div>
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-5 mb-5">
    <div class="card">
        <div class="card-body">
            <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Team Strength</div>
            <div class="text-3xl font-bold text-white">{{ $employees->total() }}</div>
            <p class="text-sm text-slate-400 mt-2">Active operators and supervisors across departments.</p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Today Attendance</div>
            <div class="text-3xl font-bold text-white">{{ $attendanceToday->count() }}</div>
            <p class="text-sm text-slate-400 mt-2">Attendance records logged for today.</p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="text-sm uppercase tracking-[0.24em] text-slate-500 font-semibold mb-3">Performance Average</div>
            <div class="text-3xl font-bold text-white">
                {{ round($employees->avg('computed_performance') ?? $employees->avg('performance_score') ?? 0) }}%
            </div>
            <p class="text-sm text-slate-400 mt-2">Based on task completion and attendance.</p>
        </div>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Shift</th>
                    <th>Attendance</th>
                    <th>Assigned Work</th>
                    <th>Performance</th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @forelse($employees as $employee)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold text-white"
                                 style="background: linear-gradient(135deg, #8b5cf6, #6366f1);">
                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-white text-sm truncate">{{ $employee->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $employee->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-slate-400 text-sm font-medium">{{ $employee->department ?? 'Unassigned' }}</td>
                    <td class="text-slate-400 text-sm font-medium">
                        <div class="inline-flex items-center gap-2">
                            <span class="font-semibold text-white">{{ $employee->shift_label }}</span>
                            <span class="text-xs text-slate-400">{{ $employee->shift_start ? $employee->shift_start->format('H:i') : '—' }} - {{ $employee->shift_end ? $employee->shift_end->format('H:i') : '—' }}</span>
                        </div>
                    </td>
                    <td>
                        @php $status = $attendanceToday->get($employee->id); @endphp
                        @if($status === 'present')
                            <span class="badge badge-teal">✅ Present</span>
                        @elseif($status === 'late')
                            <span class="badge badge-gold">⏰ Late</span>
                        @elseif($status === 'absent')
                            <span class="badge badge-rose">❌ Absent</span>
                        @elseif($status === 'off')
                            <span class="badge badge-violet">🟡 Leave</span>
                        @else
                            <span class="badge badge-slate">Missing</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $activeTask = optional($employee->tasksAssigned->first());
                            $assignedCount = $employee->assigned_task_count;
                            $completedCount = $employee->completed_task_count;
                        @endphp
                        <div class="space-y-1 text-sm">
                            <div class="font-semibold text-white">{{ $activeTask->title ?? 'No active task' }}</div>
                            <div class="text-slate-400">{{ $completedCount }} of {{ $assignedCount }} completed</div>
                        </div>
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <span>{{ $employee->computed_performance }}%</span>
                            <div class="w-full h-2 bg-slate-700 rounded-full overflow-hidden">
                                <div class="h-full rounded-full" style="width:{{ $employee->computed_performance }}%; background: linear-gradient(135deg, #2dd4bf, #0d9488);"></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('employees.show', $employee) }}" class="text-sm text-teal hover:text-white font-semibold">View</a>
                            <a href="{{ route('attendances.create', ['user_id' => $employee->id, 'date' => date('Y-m-d')]) }}" class="text-sm btn-ghost ml-2">Mark Today</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-16 text-slate-600">No employees found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-800">
        {{ $employees->links() }}
    </div>
</div>
@endsection

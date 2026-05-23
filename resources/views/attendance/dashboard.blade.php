@extends('layouts.app')
@section('title', 'Smart Attendance Dashboard')
@section('page-title', 'Smart QR Attendance')
@section('page-subtitle', 'Live workforce monitoring and attendance analytics')

@section('content')
<div class="grid gap-6 xl:grid-cols-3">
    <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_20px_80px_rgba(71,85,105,0.18)] backdrop-blur-xl">
        <div class="text-sm uppercase text-slate-400 tracking-[0.28em] mb-4">Employees Present</div>
        <div class="text-4xl font-bold text-cyan-300">{{ $presentCount }}</div>
        <p class="text-sm text-slate-500 mt-2">Real-time attendance count for today.</p>
    </div>
    <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_20px_80px_rgba(71,85,105,0.18)] backdrop-blur-xl">
        <div class="text-sm uppercase text-slate-400 tracking-[0.28em] mb-4">Late Arrivals</div>
        <div class="text-4xl font-bold text-violet-300">{{ $lateCount }}</div>
        <p class="text-sm text-slate-500 mt-2">Employees marked late by existing shift windows.</p>
    </div>
    <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_20px_80px_rgba(71,85,105,0.18)] backdrop-blur-xl">
        <div class="text-sm uppercase text-slate-400 tracking-[0.28em] mb-4">Attendance Rate</div>
        <div class="text-4xl font-bold text-emerald-300">{{ $attendancePercentage }}%</div>
        <p class="text-sm text-slate-500 mt-2">Percentage of scheduled staff present today.</p>
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-[1.7fr_1fr]">
    <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_20px_80px_rgba(71,85,105,0.18)] backdrop-blur-xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <div class="text-sm uppercase text-slate-400 tracking-[0.28em]">Weekly Attendance Trend</div>
                <h2 class="text-2xl font-semibold text-white mt-2">Production Floor Overview</h2>
            </div>
        </div>
        <canvas id="attendanceChart" class="w-full h-80"></canvas>
    </div>

    <div class="space-y-6">
        <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_20px_80px_rgba(71,85,105,0.18)] backdrop-blur-xl">
            <div class="text-sm uppercase tracking-[0.28em] text-slate-400 mb-4">Quick Status</div>
            <div class="grid gap-4">
                <div class="rounded-2xl bg-slate-900/80 p-4 border border-slate-800">
                    <div class="text-xs uppercase tracking-[0.25em] text-slate-500">Absent Today</div>
                    <div class="text-3xl font-bold text-rose-400">{{ $absentCount }}</div>
                </div>
                <div class="rounded-2xl bg-slate-900/80 p-4 border border-slate-800">
                    <div class="text-xs uppercase tracking-[0.25em] text-slate-500">On Leave</div>
                    <div class="text-3xl font-bold text-indigo-300">{{ $onLeaveCount }}</div>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_20px_80px_rgba(71,85,105,0.18)] backdrop-blur-xl">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <div class="text-sm uppercase tracking-[0.28em] text-slate-400">Latest QR Activity</div>
                    <h3 class="text-lg font-semibold text-white">Recent scans</h3>
                </div>
                <span class="text-xs uppercase tracking-[0.18em] text-slate-500">Real time</span>
            </div>
            <div class="space-y-3">
                @forelse($recentActivity as $activity)
                <div class="rounded-2xl border border-slate-800 bg-slate-900/80 p-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="text-white font-semibold">{{ $activity->user->name }}</div>
                            <div class="text-xs text-slate-500">{{ $activity->date->format('M d, Y') }} · {{ $activity->check_in ?? 'No check in' }}</div>
                        </div>
                        <span class="text-xs uppercase tracking-[0.18em] text-{{ $activity->status === 'late' ? 'rose' : ($activity->status === 'absent' ? 'amber' : 'emerald') }}-300">{{ str_replace('_', ' ', ucfirst($activity->status)) }}</span>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-500">No attendance activity recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const attendanceLabels = @json($weeklyData->pluck('date')->map(fn($date) => $date->format('M d')));
    const attendancePresent = @json($weeklyData->pluck('present_count'));
    const attendanceLate = @json($weeklyData->pluck('late_count'));
    const attendanceAbsent = @json($weeklyData->pluck('absent_count'));

    const ctx = document.getElementById('attendanceChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: attendanceLabels,
                datasets: [
                    {
                        label: 'Present',
                        data: attendancePresent,
                        borderColor: '#22d3ee',
                        backgroundColor: 'rgba(34,211,238,0.18)',
                        tension: 0.35,
                        fill: true,
                    },
                    {
                        label: 'Late',
                        data: attendanceLate,
                        borderColor: '#a78bfa',
                        backgroundColor: 'rgba(167,139,250,0.16)',
                        tension: 0.35,
                        fill: true,
                    },
                    {
                        label: 'Absent',
                        data: attendanceAbsent,
                        borderColor: '#fb7185',
                        backgroundColor: 'rgba(251,113,133,0.14)',
                        tension: 0.35,
                        fill: true,
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148,163,184,0.2)' },
                        ticks: { color: '#94a3b8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8' }
                    }
                },
                plugins: {
                    legend: { labels: { color: '#cbd5e1' } },
                }
            }
        });
    }
</script>@endpush

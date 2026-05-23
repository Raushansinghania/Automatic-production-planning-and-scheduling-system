@extends('layouts.app')
@section('title', 'Attendance Report')
@section('page-title', 'Monthly Attendance Report')
@section('page-subtitle', 'Your working hours, attendance trends, and export-ready summary')

@section('header-actions')
    <a href="{{ route('attendance.report.pdf') }}" class="btn-secondary">Download PDF</a>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-[1.3fr_0.7fr]">
    <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_30px_80px_rgba(15,23,42,0.35)] backdrop-blur-xl">
        <div class="mb-6">
            <div class="text-sm uppercase tracking-[0.24em] text-slate-500">Overview</div>
            <h2 class="text-2xl font-semibold text-white">{{ auth()->user()->name }}'s attendance this month</h2>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-3xl bg-slate-900/80 p-5 border border-slate-800">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-500">Present</div>
                <div class="text-3xl font-bold text-teal-300">{{ $reportSummary['present'] }}</div>
            </div>
            <div class="rounded-3xl bg-slate-900/80 p-5 border border-slate-800">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-500">Late</div>
                <div class="text-3xl font-bold text-fuchsia-300">{{ $reportSummary['late'] }}</div>
            </div>
            <div class="rounded-3xl bg-slate-900/80 p-5 border border-slate-800">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-500">Absent</div>
                <div class="text-3xl font-bold text-rose-400">{{ $reportSummary['absent'] }}</div>
            </div>
        </div>

        <div class="mt-6 rounded-3xl bg-slate-900/80 p-5 border border-slate-800">
            <div class="text-sm uppercase tracking-[0.24em] text-slate-500 mb-3">Work hours this month</div>
            <div class="text-3xl font-semibold text-white">{{ number_format($reportSummary['hours'], 2) }}h</div>
            <p class="text-sm text-slate-500 mt-2">Total logged hours from complete check-in/out records.</p>
        </div>
    </div>
    <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_30px_80px_rgba(15,23,42,0.35)] backdrop-blur-xl">
        <div class="text-sm uppercase tracking-[0.24em] text-slate-500 mb-4">Legend</div>
        <div class="space-y-3 text-slate-400">
            <div class="rounded-3xl bg-slate-900/80 p-4 border border-slate-800">Present, on-time, and half-day records are counted as active attendance.</div>
            <div class="rounded-3xl bg-slate-900/80 p-4 border border-slate-800">Late login records increase delayed attendance visibility.</div>
            <div class="rounded-3xl bg-slate-900/80 p-4 border border-slate-800">Absents are automatically flagged by the system.</div>
            <div class="rounded-3xl bg-slate-900/80 p-4 border border-slate-800">Download the PDF for compliance and payroll review.</div>
        </div>
    </div>
</div>

<div class="mt-6 rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_30px_80px_rgba(15,23,42,0.35)] backdrop-blur-xl overflow-x-auto">
    <table class="min-w-full text-left text-sm text-slate-300">
        <thead class="border-b border-slate-800 bg-slate-950/90 text-slate-400 uppercase tracking-[0.16em] text-xs">
            <tr>
                <th class="px-4 py-4">Date</th>
                <th class="px-4 py-4">Status</th>
                <th class="px-4 py-4">Check In</th>
                <th class="px-4 py-4">Check Out</th>
                <th class="px-4 py-4">Hours</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
            @php
                $hours = $record->check_in && $record->check_out ? round(\Illuminate\Support\Carbon::parse($record->check_in)->diffInMinutes(\Illuminate\Support\Carbon::parse($record->check_out)) / 60, 2) : null;
            @endphp
            <tr class="border-b border-slate-800 hover:bg-slate-950/90 transition-colors">
                <td class="px-4 py-4">{{ $record->date->format('M d, Y') }}</td>
                <td class="px-4 py-4 capitalize">{{ str_replace('_', ' ', $record->status) }}</td>
                <td class="px-4 py-4">{{ $record->check_in ?? '—' }}</td>
                <td class="px-4 py-4">{{ $record->check_out ?? '—' }}</td>
                <td class="px-4 py-4">{{ $hours ? $hours . 'h' : '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No records available for this month.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

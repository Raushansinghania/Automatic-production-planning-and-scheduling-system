@extends('layouts.app')
@section('title', 'Attendance History')
@section('page-title', 'My Attendance History')
@section('page-subtitle', 'Review your daily attendance records and shift summary')

@section('content')
<div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_30px_80px_rgba(15,23,42,0.35)] backdrop-blur-xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Attendance history</p>
            <h2 class="text-2xl font-semibold text-white">All recorded shifts</h2>
        </div>
        <a href="{{ route('attendance.report') }}" class="btn-secondary">Monthly Report</a>
    </div>

    <div class="overflow-x-auto rounded-3xl bg-slate-900/80 border border-white/10">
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
                <tr class="border-b border-slate-800 hover:bg-slate-950/90 transition-colors">
                    <td class="px-4 py-4">{{ $record->date->format('M d, Y') }}</td>
                    <td class="px-4 py-4 capitalize">{{ str_replace('_', ' ', $record->status) }}</td>
                    <td class="px-4 py-4">{{ $record->check_in ?? '—' }}</td>
                    <td class="px-4 py-4">{{ $record->check_out ?? '—' }}</td>
                    @php
                        $hours = null;
                        if ($record->check_in && $record->check_out) {
                            $hours = round(\Illuminate\Support\Carbon::parse($record->check_in)->diffInMinutes(\Illuminate\Support\Carbon::parse($record->check_out)) / 60, 2);
                        }
                    @endphp
                    <td class="px-4 py-4">{{ $hours ? $hours . 'h' : '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No attendance history found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $records->links() }}</div>
</div>
@endsection

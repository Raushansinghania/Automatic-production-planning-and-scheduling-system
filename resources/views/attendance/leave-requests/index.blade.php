@extends('layouts.app')
@section('title', 'Leave Requests')
@section('page-title', 'Leave Requests')
@section('page-subtitle', 'Review and approve workforce leave requests')

@section('content')
<div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_30px_80px_rgba(15,23,42,0.35)] backdrop-blur-xl overflow-x-auto">
    <table class="min-w-full text-left text-sm text-slate-300">
        <thead class="border-b border-slate-800 bg-slate-950/90 text-slate-400 uppercase tracking-[0.16em] text-xs">
            <tr>
                <th class="px-4 py-4">Employee</th>
                <th class="px-4 py-4">Leave Type</th>
                <th class="px-4 py-4">Period</th>
                <th class="px-4 py-4">Status</th>
                <th class="px-4 py-4">Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $leave)
            <tr class="border-b border-slate-800 hover:bg-slate-950/90 transition-colors">
                <td class="px-4 py-4">{{ $leave->user->name }}</td>
                <td class="px-4 py-4">{{ ucfirst($leave->leave_type) }}</td>
                <td class="px-4 py-4">{{ $leave->start_date->format('M d') }} – {{ $leave->end_date->format('M d') }}</td>
                <td class="px-4 py-4 capitalize">{{ $leave->status }}</td>
                <td class="px-4 py-4">{{ strlen($leave->reason) > 80 ? substr($leave->reason, 0, 80) . '...' : $leave->reason }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No leave requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-6">{{ $requests->links() }}</div>
</div>
@endsection

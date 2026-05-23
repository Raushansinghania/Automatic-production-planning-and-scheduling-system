@extends('layouts.app')
@section('title', 'Attendance Records')
@section('page-title', 'Attendance')
@section('page-subtitle', 'All attendance records')

@section('content')
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Employee</th>
                    <th>Status</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $r)
                <tr>
                    <td>{{ $r->date->format('M d, Y') }}</td>
                    <td>{{ $r->user->name }}</td>
                    <td>{{ ucfirst($r->status) }}</td>
                    <td>{{ $r->check_in ?? '—' }}</td>
                    <td>{{ $r->check_out ?? '—' }}</td>
                    <td>{{ $r->notes ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-12">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-800">{{ $records->links() }}</div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'User Management')
@section('page-title', 'System Access Control')
@section('page-subtitle', 'Manage administrative and operational personnel')

@section('header-actions')
    <a href="{{ route('admin.users.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Register New User
    </a>
@endsection

@section('content')
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>User Identity</th>
                    <th>Access Level</th>
                    <th>Department</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @forelse($users as $user)
                <tr class="{{ $user->id === auth()->id() ? 'bg-violet-500/5' : '' }}">
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold text-white shadow-lg flex-shrink-0"
                                 style="background: linear-gradient(135deg, #8b5cf6, #6366f1);">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-white text-sm truncate">
                                    {{ $user->name }}
                                    @if($user->id === auth()->id())
                                    <span class="ml-1 text-[10px] text-violet-400 bg-violet-400/10 px-1.5 py-0.5 rounded font-bold uppercase tracking-widest">Active Session</span>
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-{{ $user->role }} capitalize font-bold">{{ $user->role }}</span>
                    </td>
                    <td class="text-gray-400 text-sm font-medium">{{ $user->department ?? 'General' }}</td>
                    <td class="text-gray-500 font-mono text-[11px]">{{ $user->phone ?? '—' }}</td>
                    <td>
                        @if($user->is_active)
                        <span class="badge badge-completed">Enabled</span>
                        @else
                        <span class="badge badge-cancelled">Disabled</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" 
                               class="px-3 py-1.5 text-xs font-semibold text-gray-400 border border-gray-700 rounded-lg hover:bg-gray-700 transition-colors">
                                Edit
                            </a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                                  onsubmit="return confirm('Permanently remove access for {{ $user->name }}?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger px-3 py-1.5 text-xs">Revoke Access</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-16 text-gray-600">No users found in the system catalog.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-gray-800">{{ $users->links() }}</div>
    @endif
</div>
@endsection

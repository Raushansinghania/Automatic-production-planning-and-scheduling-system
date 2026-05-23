@extends('layouts.app')
@section('title', 'Machines')
@section('page-title', 'Machine Fleet')
@section('page-subtitle', 'Manage your industrial assets and maintenance cycles.')

@section('header-actions')
    <a href="{{ route('machines.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Provision New Machine
    </a>
@endsection

@section('content')
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($machines as $machine)
    <div class="card overflow-hidden group">
        {{-- Machine Visual Header --}}
        <div class="h-2 bg-gradient-to-r {{ $machine->status === 'maintenance' ? 'from-orange-400 to-red-400' : 'from-blue-500 to-indigo-600' }}"></div>
        
        <div class="p-8">
            <div class="flex items-start justify-between mb-6">
                <div class="min-w-0">
                    <h3 class="text-lg font-black tracking-tight" style="color: var(--text-main);">{{ $machine->name }}</h3>
                    <p class="text-[10px] font-black uppercase tracking-widest text-blue-600 mt-0.5">{{ $machine->machine_code }}</p>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <span class="badge badge-{{ $machine->status }}">
                        {{ $machine->status }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="p-4 rounded-2xl bg-white/50 border border-white/20">
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Capacity</p>
                    <p class="text-xl font-black text-gray-800">{{ number_format($machine->capacity_per_hour) }}</p>
                    <p class="text-[9px] font-bold text-gray-400">UNITS / HR</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/50 border border-white/20">
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Load</p>
                    <p class="text-xl font-black text-gray-800">{{ $machine->active_schedules_count }}</p>
                    <p class="text-[9px] font-bold text-gray-400">ACTIVE JOBS</p>
                </div>
            </div>

            @if($machine->location)
            <div class="flex items-center gap-2 mb-6 text-gray-500">
                <svg class="w-4 h-4 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="text-[10px] font-bold uppercase tracking-widest">{{ $machine->location }}</span>
            </div>
            @endif

            <div class="flex items-center gap-3 pt-6 border-t border-gray-100/50">
                <a href="{{ route('machines.show', $machine) }}" class="flex-1 btn-secondary text-[10px] uppercase tracking-widest font-black py-2">
                    Details
                </a>
                
                <form method="POST" action="{{ route('machines.toggleMaintenance', $machine) }}">
                    @csrf
                    <button type="submit" class="p-2.5 rounded-lg border border-gray-200 hover:bg-orange-50 hover:text-orange-600 hover:border-orange-200 transition-all group/btn" title="Toggle Maintenance">
                        <svg class="w-4 h-4 {{ $machine->status === 'maintenance' ? 'text-orange-600' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </form>

                <div class="flex items-center gap-1">
                    <a href="{{ route('machines.edit', $machine) }}" class="p-2.5 rounded-lg border border-gray-100 hover:bg-blue-50 hover:text-blue-600 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="lg:col-span-3 card p-20 text-center">
        <div class="w-20 h-20 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
        </div>
        <h3 class="text-xl font-black mb-2">No Machines Detected</h3>
        <p class="text-sm text-gray-500 mb-8 max-w-xs mx-auto">Your production floor is currently empty. Provision your first machine to start scheduling.</p>
        <a href="{{ route('machines.create') }}" class="btn-primary">Provision Machine</a>
    </div>
    @endforelse
</div>

@if($machines->hasPages())
<div class="mt-12">{{ $machines->links() }}</div>
@endif
@endsection

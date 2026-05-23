@extends('layouts.app')
@section('title', 'My Tasks')
@section('page-title', 'Tasks')
@section('page-subtitle', 'Assigned work')

@section('content')
<div class="card overflow-hidden">
    @if(auth()->user()->isManager())
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.store') }}" class="grid grid-cols-3 gap-4">
                @csrf
                <div>
                    <input name="title" placeholder="Task title" class="form-input" required />
                </div>
                <div>
                    <select name="assigned_to" class="form-select">
                        <option value="">Unassigned</option>
                        @foreach(App\Models\User::whereIn('role',['operator','manager'])->get() as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} — {{ $u->department }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <input type="date" name="due_date" class="form-input" />
                    <button class="btn-primary">Create Task</button>
                </div>
            </form>
        </div>
    </div>
    @endif
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr><th>Title</th><th>Assignee</th><th>Due</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($tasks as $t)
                <tr>
                    <td>{{ $t->title }}</td>
                    <td>{{ $t->assignee->name ?? 'Unassigned' }}</td>
                    <td>{{ $t->due_date?->format('M d') ?? '—' }}</td>
                    <td>{{ ucfirst($t->status) }}</td>
                    <td>
                        @if(auth()->user()->id === $t->assigned_to || auth()->user()->isManager())
                        <form method="POST" action="{{ route('tasks.update', $t) }}">
                            @csrf @method('PUT')
                            <select name="status" onchange="this.form.submit()">
                                <option value="pending" {{ $t->status==='pending'?'selected':'' }}>Pending</option>
                                <option value="in_progress" {{ $t->status==='in_progress'?'selected':'' }}>In Progress</option>
                                <option value="completed" {{ $t->status==='completed'?'selected':'' }}>Completed</option>
                            </select>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-12">No tasks found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-800">{{ $tasks->links() }}</div>
</div>
@endsection

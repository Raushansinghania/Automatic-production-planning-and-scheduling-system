<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // operator: view own tasks
    public function index()
    {
        $user = Auth::user();
        if ($user->isManager()) {
            $tasks = Task::with('assignee')->latest()->paginate(20);
        } else {
            $tasks = Task::with('assignee')->where('assigned_to', $user->id)->latest()->paginate(20);
        }
        return view('tasks.index', compact('tasks'));
    }

    // manager: create / assign task
    public function store(Request $request)
    {
        $this->authorize('create', Task::class);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|integer',
        ]);
        $data['created_by'] = Auth::id();
        Task::create($data);
        return back()->with('success', 'Task assigned.');
    }

    // operator: update status (start/complete)
    public function update(Request $request, Task $task)
    {
        $user = Auth::user();
        if ($user->id !== $task->assigned_to && !$user->isManager()) {
            abort(403);
        }
        $data = $request->validate(['status' => 'required|in:pending,in_progress,completed']);
        $task->update($data);
        return back()->with('success', 'Task updated.');
    }
}

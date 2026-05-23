<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::withCount([
            'tasksAssigned as assigned_task_count',
            'tasksAssigned as completed_task_count' => function ($query) {
                $query->where('status', 'completed');
            },
        ])
        ->with(['tasksAssigned' => function ($query) {
            $query->where('status', '!=', 'completed')->latest()->limit(1);
        }])
        ->whereIn('role', ['operator', 'manager'])
        ->orderBy('department')
        ->orderBy('name')
        ->paginate(15);

        $attendanceToday = Attendance::whereDate('date', today())
            ->pluck('status', 'user_id');

        return view('employees.index', compact('employees', 'attendanceToday'));
    }

    public function show(User $employee)
    {
        $attendances = $employee->attendances()->latest()->take(20)->get();
        $assignedTasks = $employee->tasksAssigned()->latest()->get();

        return view('employees.show', compact('employee', 'attendances', 'assignedTasks'));
    }
}

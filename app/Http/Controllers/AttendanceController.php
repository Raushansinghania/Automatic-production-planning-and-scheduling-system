<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    // Admin: view all attendance
    public function index()
    {
        $this->authorize('viewAny', Attendance::class);
        $records = Attendance::with('user')->latest()->paginate(30);
        return view('attendances.index', compact('records'));
    }

    // simple create page for managers
    public function create()
    {
        $this->authorize('create', Attendance::class);
        $selectedUser = null;
        if (request()->filled('user_id')) {
            $selectedUser = User::find(request('user_id'));
        }
        return view('attendances.mark', compact('selectedUser'));
    }

    // Manager: mark attendance for a user
    public function store(Request $request)
    {
        $this->authorize('create', Attendance::class);

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,half_day,on_leave',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'notes' => 'nullable|string',
        ]);

        $data['created_by'] = Auth::id();
        Attendance::updateOrCreate(
            ['user_id' => $data['user_id'], 'date' => $data['date']],
            $data
        );

        // update user's last_attendance_at
        $user = User::find($data['user_id']);
        if ($user) {
            $user->last_attendance_at = now();
            $user->saveQuietly();
        }

        return back()->with('success', 'Attendance recorded.');
    }
}

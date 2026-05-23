<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    public function index()
    {
        if (! Auth::user()->isManager()) {
            abort(403);
        }

        $requests = LeaveRequest::with(['user', 'approver'])->latest()->paginate(20);
        return view('attendance.leave-requests.index', compact('requests'));
    }

    public function create()
    {
        return view('attendance.leave-requests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'leave_type' => 'required|in:sick,paid,unpaid,personal',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10|max:700',
        ]);

        $data['user_id'] = Auth::id();
        LeaveRequest::create($data);

        return redirect()->route('attendance.history')->with('success', 'Leave request sent for approval.');
    }
}

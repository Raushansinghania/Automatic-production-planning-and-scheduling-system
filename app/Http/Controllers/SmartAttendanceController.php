<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\QrSession;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SmartAttendanceController extends Controller
{
    public function dashboard()
    {
        if (! Auth::user()->isManager()) {
            abort(403);
        }

        $totalEmployees = User::whereIn('role', ['operator', 'manager'])->count();
        $today = today();

        $todayRecords = Attendance::whereDate('date', $today)->with('user')->get();
        $presentCount = $todayRecords->whereIn('status', ['present', 'late', 'half_day'])->count();
        $lateCount = $todayRecords->where('status', 'late')->count();
        $onLeaveCount = $todayRecords->where('status', 'on_leave')->count();
        $absentCount = max(0, $totalEmployees - $todayRecords->whereIn('status', ['present', 'late', 'half_day', 'on_leave'])->count());
        $attendancePercentage = $totalEmployees ? round($presentCount / $totalEmployees * 100) : 0;

        $weeklyData = Attendance::selectRaw(
            'date, COUNT(*) as total, SUM(CASE WHEN status IN ("present","late","half_day") THEN 1 ELSE 0 END) as present_count, SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late_count, SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent_count'
        )
        ->where('date', '>=', $today->subDays(6))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        $recentActivity = Attendance::with('user')->latest()->limit(8)->get();

        return view('attendance.dashboard', compact(
            'totalEmployees',
            'presentCount',
            'lateCount',
            'onLeaveCount',
            'absentCount',
            'attendancePercentage',
            'weeklyData',
            'recentActivity'
        ));
    }

    public function qrBoard()
    {
        if (! Auth::user()->isManager()) {
            abort(403);
        }

        $session = $this->createQrSession();
        return view('attendance.qr-board', compact('session'));
    }

    public function generateSession()
    {
        if (! Auth::user()->isManager()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $session = $this->createQrSession();
        return response()->json([
            'token' => $session->token,
            'expires_at' => $session->expires_at->toIso8601String(),
            'svg' => QrCode::size(280)->margin(0)->generate($session->token),
        ]);
    }

    public function scanPage()
    {
        $user = Auth::user();
        $recentLogs = Attendance::where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();
            
        return view('attendance.scan', compact('recentLogs'));
    }

    public function submitScan(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'selfie' => 'nullable|string',
        ]);

        $session = QrSession::where('token', $request->token)
            ->where('expires_at', '>=', now())
            ->where('is_active', true)
            ->first();

        if (! $session) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'The scanned QR code is invalid or expired.'
                ], 400);
            }
            return back()->withErrors(['token' => 'The scanned QR code is invalid or expired.'])->withInput();
        }

        $user = Auth::user();
        $today = today();
        $now = now();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        $status = 'present';
        if ($user->shift_start) {
            $shiftStart = $now->copy()->setTimeFromTimeString($user->shift_start->format('H:i'));
            if ($now->greaterThan($shiftStart->addMinutes(10))) {
                $status = 'late';
            }
        }

        $sharedAttributes = [
            'gps_latitude' => $request->latitude,
            'gps_longitude' => $request->longitude,
        ];

        if ($request->filled('selfie') && str_starts_with($request->selfie, 'data:image')) {
            $contents = base64_decode(preg_replace('#^data:image/[^;]+;base64,#', '', $request->selfie));
            $filename = 'attendance/selfies/' . Str::random(24) . '.png';
            Storage::disk('public')->put($filename, $contents);
            $sharedAttributes['selfie_path'] = $filename;
        }

        $type = 'Check-in';
        if ($attendance) {
            if ($attendance->check_in && $attendance->check_out) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Attendance for today is already complete.'
                    ], 400);
                }
                return back()->withErrors(['token' => 'Attendance for today is already complete.']);
            }

            $attendance->check_out = $now->format('H:i');
            if ($attendance->status === 'absent' || $attendance->status === 'on_leave') {
                $attendance->status = $status;
            } elseif ($attendance->status === 'half_day') {
                $attendance->status = 'present';
            }
            $attendance->fill($sharedAttributes);
            $attendance->save();

            $message = 'Checkout recorded successfully.';
            $type = 'Check-out';
        } else {
            $attendance = Attendance::create(array_merge([
                'user_id' => $user->id,
                'date' => $today,
                'status' => $status,
                'check_in' => $now->format('H:i'),
                'check_out' => null,
                'notes' => 'QR attendance scan recorded',
                'created_by' => $user->id,
            ], $sharedAttributes));

            $message = 'Check-in recorded successfully.';
            $type = 'Check-in';
        }

        $session->is_active = false;
        $session->saveQuietly();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => ucfirst($attendance->status),
                'type' => $type,
                'employee' => [
                    'name' => $user->name,
                    'department' => $user->department ?? 'Production Floor A',
                    'role' => ucfirst($user->role),
                    'shift' => $user->shift_label,
                    'shift_range' => $user->shift_range,
                    'time' => $now->format('h:i A'),
                ]
            ]);
        }

        return back()->with('success', $message . ' Status: ' . ucfirst($attendance->status));
    }

    public function history()
    {
        $records = Attendance::where('user_id', Auth::id())
            ->latest('date')
            ->paginate(20);

        return view('attendance.history', compact('records'));
    }

    public function report()
    {
        $user = Auth::user();
        $month = now()->month;
        $records = Attendance::where('user_id', $user->id)
            ->whereMonth('date', $month)
            ->orderBy('date')
            ->get();

        $reportSummary = [
            'present' => $records->whereIn('status', ['present', 'late', 'half_day'])->count(),
            'late' => $records->where('status', 'late')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'on_leave' => $records->where('status', 'on_leave')->count(),
            'half_day' => $records->where('status', 'half_day')->count(),
            'hours' => $records->sum(function ($item) {
                if (! $item->check_in || ! $item->check_out) {
                    return 0;
                }

                return now()->setTimeFromTimeString($item->check_in)->diffInMinutes(now()->setTimeFromTimeString($item->check_out)) / 60;
            }),
        ];

        return view('attendance.report', compact('records', 'reportSummary'));
    }

    public function downloadPdf()
    {
        $user = Auth::user();
        $records = Attendance::where('user_id', $user->id)
            ->whereMonth('date', now()->month)
            ->orderBy('date')
            ->get();

        $reportSummary = [
            'present' => $records->whereIn('status', ['present', 'late', 'half_day'])->count(),
            'late' => $records->where('status', 'late')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'on_leave' => $records->where('status', 'on_leave')->count(),
            'half_day' => $records->where('status', 'half_day')->count(),
            'hours' => $records->sum(function ($item) {
                if (! $item->check_in || ! $item->check_out) {
                    return 0;
                }

                return now()->setTimeFromTimeString($item->check_in)->diffInMinutes(now()->setTimeFromTimeString($item->check_out)) / 60;
            }),
        ];

        $pdf = Pdf::loadView('attendance.report-pdf', compact('records', 'reportSummary', 'user'));
        return $pdf->download('attendance-report-' . $user->id . '.pdf');
    }

    private function createQrSession(): QrSession
    {
        return QrSession::create([
            'token' => Str::upper(Str::random(32)),
            'expires_at' => now()->addSeconds(30),
            'created_by' => Auth::id(),
            'notes' => 'Generated for live scan terminal.',
        ]);
    }
}

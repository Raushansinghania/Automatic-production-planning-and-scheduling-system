<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Attendance;
use App\Models\ProductionOrder;
use App\Models\Shift;
use App\Models\Task;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'department', 'is_active',
        'shift_start', 'shift_end', 'performance_score', 'last_attendance_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'shift_start' => 'datetime:H:i',
        'shift_end' => 'datetime:H:i',
        'last_attendance_at' => 'datetime',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function tasksAssigned()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function tasksCreated()
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function getShiftLabelAttribute(): string
    {
        if ($this->shift) {
            return $this->shift->name;
        }

        if (! $this->shift_start) {
            return 'Unassigned';
        }

        $hour = (int) $this->shift_start->format('H');

        if ($hour < 12) {
            return 'Morning';
        }

        if ($hour < 18) {
            return 'Evening';
        }

        return 'Night';
    }

    public function getShiftRangeAttribute(): string
    {
        if ($this->shift) {
            return $this->shift->start_time->format('H:i') . ' - ' . $this->shift->end_time->format('H:i');
        }

        if ($this->shift_start && $this->shift_end) {
            return $this->shift_start->format('H:i') . ' - ' . $this->shift_end->format('H:i');
        }

        return 'TBD';
    }

    public function getAssignedTaskCountAttribute(): int
    {
        return $this->tasksAssigned()->count();
    }

    public function getCompletedTaskCountAttribute(): int
    {
        return $this->tasksAssigned()->where('status', 'completed')->count();
    }

    public function getTaskCompletionRateAttribute(): int
    {
        $assigned = $this->assigned_task_count;
        if ($assigned === 0) {
            return 0;
        }

        return (int) round(($this->completed_task_count / $assigned) * 100);
    }

    public function getAttendanceScoreAttribute(): int
    {
        $latest = $this->attendances()->latest('date')->first();
        if (! $latest) {
            return 50;
        }

        return match ($latest->status) {
            'present', 'late' => 100,
            'half_day' => 70,
            'on_leave' => 70,
            'off' => 70,
            'absent' => 0,
            default => 50,
        };
    }

    public function getComputedPerformanceAttribute(): int
    {
        $taskScore = $this->task_completion_rate;
        $attendance = $this->attendance_score;
        return min(100, (int) round($taskScore * 0.85 + $attendance * 0.15));
    }

    public function isManager(): bool
    {
        return in_array($this->role, ['admin', 'manager']);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function productionOrders()
    {
        return $this->hasMany(ProductionOrder::class, 'created_by');
    }

}

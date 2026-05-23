<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'machine_code', 'description', 'capacity_per_hour',
        'status', 'location', 'last_maintenance_at',
    ];

    protected $casts = [
        'capacity_per_hour' => 'decimal:2',
        'last_maintenance_at' => 'datetime',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function activeSchedules()
    {
        return $this->hasMany(Schedule::class)->whereIn('status', ['scheduled', 'in_progress']);
    }

    public function isAvailable(): bool
    {
        return in_array($this->status, ['active', 'idle']);
    }

    /**
     * Find the next available time slot for this machine.
     */
    public function getNextAvailableTime(): \Carbon\Carbon
    {
        $lastSchedule = $this->schedules()
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->orderByDesc('end_time')
            ->first();

        return $lastSchedule ? $lastSchedule->end_time : now();
    }
    public function maintenanceLogs()
    {
        return $this->hasMany(MaintenanceLog::class);
    }

    public function getHealthColorAttribute()
    {
        if ($this->health_score >= 80) return 'emerald';
        if ($this->health_score >= 40) return 'amber';
        return 'rose';
    }

    public function needsMaintenance()
    {
        return $this->health_score < 50 || ($this->next_maintenance_at && $this->next_maintenance_at->isPast());
    }
}

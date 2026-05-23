<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_order_id', 'machine_id', 'start_time', 'end_time', 'status', 'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function getDurationHoursAttribute(): float
    {
        return round($this->start_time->diffInMinutes($this->end_time) / 60, 2);
    }
}

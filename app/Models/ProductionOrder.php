<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'product_size_id', 'created_by', 'quantity_required',
        'quantity_produced', 'status', 'priority', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function productSize()
    {
        return $this->belongsTo(ProductSize::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function getProgressPercentageAttribute(): int
    {
        if ($this->quantity_required == 0) return 0;
        return min(100, intval(($this->quantity_produced / $this->quantity_required) * 100));
    }

    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->due_date->isPast()
            && !in_array($this->status, ['completed', 'cancelled']);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . strtoupper(uniqid());
            }
        });
    }
}

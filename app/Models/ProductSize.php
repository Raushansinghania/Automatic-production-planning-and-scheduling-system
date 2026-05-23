<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSize extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'size_label', 'length', 'width', 'height',
        'unit', 'stock_quantity', 'min_stock_level', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productionOrders()
    {
        return $this->hasMany(ProductionOrder::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->min_stock_level;
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'material_product_size')
                    ->withPivot('quantity_required')
                    ->withTimestamps();
    }
}

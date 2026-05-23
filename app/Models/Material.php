<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'sku', 'unit', 'stock_level', 'min_stock_level', 'unit_cost', 'status'
    ];

    public function productSizes()
    {
        return $this->belongsToMany(ProductSize::class, 'material_product_size')
                    ->withPivot('quantity_required')
                    ->withTimestamps();
    }

    public function isLowStock()
    {
        return $this->stock_level <= $this->min_stock_level && $this->stock_level > 0;
    }

    public function isOutOfStock()
    {
        return $this->stock_level <= 0;
    }
}

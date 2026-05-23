<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('materials', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('name');
            $blueprint->string('sku')->unique();
            $blueprint->string('unit'); // e.g., kg, liters, units
            $blueprint->decimal('stock_level', 15, 2)->default(0);
            $blueprint->decimal('min_stock_level', 15, 2)->default(10);
            $blueprint->decimal('unit_cost', 15, 2)->default(0);
            $blueprint->string('status')->default('available'); // available, low_stock, out_of_stock
            $blueprint->timestamps();
        });

        // Pivot table for Product Size and Materials (Recipe)
        Schema::create('material_product_size', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('material_id')->constrained()->onDelete('cascade');
            $blueprint->foreignId('product_size_id')->constrained()->onDelete('cascade');
            $blueprint->decimal('quantity_required', 15, 2);
            $blueprint->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('material_product_size');
        Schema::dropIfExists('materials');
    }
};

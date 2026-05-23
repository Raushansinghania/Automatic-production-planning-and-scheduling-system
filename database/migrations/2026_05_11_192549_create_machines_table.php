<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('machine_code')->unique();
            $table->text('description')->nullable();
            $table->decimal('capacity_per_hour', 10, 2)->default(100); // units per hour
            $table->enum('status', ['active', 'idle', 'maintenance', 'offline'])->default('idle');
            $table->string('location')->nullable();
            $table->timestamp('last_maintenance_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machines');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->time('shift_start')->nullable()->after('department');
            $table->time('shift_end')->nullable()->after('shift_start');
            $table->integer('performance_score')->default(0)->after('shift_end');
            $table->timestamp('last_attendance_at')->nullable()->after('performance_score');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['shift_start', 'shift_end', 'performance_score', 'last_attendance_at']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('production_orders', 'due_date')) {
            Schema::table('production_orders', function (Blueprint $table) {
                $table->date('due_date')->nullable()->after('priority');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('production_orders', 'due_date')) {
            Schema::table('production_orders', function (Blueprint $table) {
                $table->dropColumn('due_date');
            });
        }
    }
};

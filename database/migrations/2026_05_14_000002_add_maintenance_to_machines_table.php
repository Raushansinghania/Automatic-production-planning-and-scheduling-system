<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('machines', function (Blueprint $blueprint) {
            $blueprint->integer('health_score')->default(100);
            if (! Schema::hasColumn('machines', 'last_maintenance_at')) {
                $blueprint->timestamp('last_maintenance_at')->nullable();
            }
            $blueprint->timestamp('next_maintenance_at')->nullable();
        });

        Schema::create('maintenance_logs', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('machine_id')->constrained()->onDelete('cascade');
            $blueprint->string('type'); // routine, repair, emergency
            $blueprint->text('description');
            $blueprint->timestamp('performed_at');
            $blueprint->integer('cost')->default(0);
            $blueprint->string('performed_by')->nullable();
            $blueprint->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('maintenance_logs');
        Schema::table('machines', function (Blueprint $blueprint) {
            $columnsToDrop = ['health_score', 'next_maintenance_at'];
            $blueprint->dropColumn($columnsToDrop);
        });
    }
};

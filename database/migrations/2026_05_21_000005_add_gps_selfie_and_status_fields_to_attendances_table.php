<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (! Schema::hasColumn('attendances', 'gps_latitude')) {
                $table->decimal('gps_latitude', 10, 7)->nullable()->after('check_out');
                $table->decimal('gps_longitude', 10, 7)->nullable()->after('gps_latitude');
                $table->string('selfie_path')->nullable()->after('gps_longitude');
            }
        });

        DB::statement("ALTER TABLE attendances MODIFY status ENUM('present','absent','late','off','half_day','on_leave') NOT NULL DEFAULT 'present'");
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'selfie_path')) {
                $table->dropColumn(['gps_latitude', 'gps_longitude', 'selfie_path']);
            }
        });

        DB::statement("ALTER TABLE attendances MODIFY status ENUM('present','absent','late','off') NOT NULL DEFAULT 'present'");
    }
};

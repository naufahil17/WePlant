<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // SQLite: Add columns using raw SQL
            DB::statement('ALTER TABLE drone_sessions ADD COLUMN scan_mode VARCHAR(50) DEFAULT NULL');
            DB::statement('ALTER TABLE drone_sessions ADD COLUMN scan_boundary TEXT DEFAULT NULL');
            DB::statement('ALTER TABLE drone_sessions ADD COLUMN scan_progress INTEGER DEFAULT 0');
        } else {
            Schema::table('drone_sessions', function (Blueprint $table) {
                $table->string('scan_mode')->nullable()->after('mission_id');
                $table->text('scan_boundary')->nullable()->after('scan_mode');
                $table->integer('scan_progress')->default(0)->after('scan_boundary');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // SQLite doesn't support DROP COLUMN easily, would need to recreate table
            // For now, just leave it
        } else {
            Schema::table('drone_sessions', function (Blueprint $table) {
                $table->dropColumn(['scan_mode', 'scan_boundary', 'scan_progress']);
            });
        }
    }
};

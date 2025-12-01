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
        // Get existing columns
        if (DB::getDriverName() === 'sqlite') {
            $columns = collect(DB::select('PRAGMA table_info(scans)'))->pluck('name')->toArray();
        } else {
            $columns = Schema::getColumnListing('scans');
        }
        
        // Add columns only if they don't exist
        if (DB::getDriverName() === 'sqlite') {
            // SQLite: Use raw SQL
            if (!in_array('detection_count', $columns)) {
                DB::statement('ALTER TABLE scans ADD COLUMN detection_count INTEGER NOT NULL DEFAULT 0');
            }
            if (!in_array('detection_type', $columns)) {
                DB::statement('ALTER TABLE scans ADD COLUMN detection_type VARCHAR(255)');
            }
            if (!in_array('detection_data', $columns)) {
                DB::statement('ALTER TABLE scans ADD COLUMN detection_data TEXT');
            }
            if (!in_array('image_path', $columns)) {
                DB::statement('ALTER TABLE scans ADD COLUMN image_path VARCHAR(255)');
            }
            if (!in_array('ml_model_version', $columns)) {
                DB::statement('ALTER TABLE scans ADD COLUMN ml_model_version VARCHAR(255)');
            }
        } else {
            // Other databases: Use Schema builder
            Schema::table('scans', function (Blueprint $table) use ($columns) {
                if (!in_array('detection_count', $columns)) {
                    $table->integer('detection_count')->default(0)->after('confidence');
                }
                if (!in_array('detection_type', $columns)) {
                    $table->string('detection_type')->nullable()->after('detection_count');
                }
                if (!in_array('detection_data', $columns)) {
                    $table->text('detection_data')->nullable()->after('detection_type');
                }
                if (!in_array('image_path', $columns)) {
                    $table->string('image_path')->nullable()->after('detection_data');
                }
                if (!in_array('ml_model_version', $columns)) {
                    $table->string('ml_model_version')->nullable()->after('image_path');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = Schema::getColumnListing('scans');
        
        Schema::table('scans', function (Blueprint $table) use ($columns) {
            if (in_array('ml_model_version', $columns)) {
                $table->dropColumn('ml_model_version');
            }
            if (in_array('image_path', $columns)) {
                $table->dropColumn('image_path');
            }
            if (in_array('detection_data', $columns)) {
                $table->dropColumn('detection_data');
            }
            if (in_array('detection_type', $columns)) {
                $table->dropColumn('detection_type');
            }
            if (in_array('detection_count', $columns)) {
                $table->dropColumn('detection_count');
            }
        });
    }
};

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
            // SQLite doesn't support ENUM, use VARCHAR with CHECK constraint
            DB::statement('CREATE TABLE mission_waypoints (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                mission_id INTEGER NOT NULL,
                sequence INTEGER DEFAULT 0,
                latitude DECIMAL(10,8) NOT NULL,
                longitude DECIMAL(11,8) NOT NULL,
                altitude DECIMAL(8,2) DEFAULT 50.00,
                speed DECIMAL(8,2),
                action VARCHAR(255) DEFAULT "waypoint" CHECK(action IN ("waypoint", "scan", "spray", "return_home")),
                delay_seconds INTEGER DEFAULT 0,
                notes TEXT,
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                FOREIGN KEY (mission_id) REFERENCES missions(id) ON DELETE CASCADE
            )');
        } else {
            Schema::create('mission_waypoints', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mission_id')->constrained()->onDelete('cascade');
                $table->integer('sequence')->default(0);
                $table->decimal('latitude', 10, 8);
                $table->decimal('longitude', 11, 8);
                $table->decimal('altitude', 8, 2)->default(50.00);
                $table->decimal('speed', 8, 2)->nullable();
                $table->enum('action', ['waypoint', 'scan', 'spray', 'return_home'])->default('waypoint');
                $table->integer('delay_seconds')->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mission_waypoints');
    }
};

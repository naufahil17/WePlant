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
            DB::statement('CREATE TABLE drone_sessions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                mission_id INTEGER,
                session_id VARCHAR(255) UNIQUE NOT NULL,
                status VARCHAR(255) DEFAULT "idle" CHECK(status IN ("idle", "arming", "armed", "taking_off", "flying", "landing", "landed", "emergency", "disconnected")),
                latitude DECIMAL(10,8),
                longitude DECIMAL(11,8),
                altitude DECIMAL(8,2) DEFAULT 0.00,
                speed DECIMAL(8,2) DEFAULT 0.00,
                heading DECIMAL(5,2) DEFAULT 0.00,
                battery_percentage INTEGER DEFAULT 100,
                signal_strength INTEGER DEFAULT 100,
                current_waypoint_index INTEGER,
                started_at TIMESTAMP,
                ended_at TIMESTAMP,
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (mission_id) REFERENCES missions(id) ON DELETE SET NULL
            )');
        } else {
            Schema::create('drone_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('mission_id')->nullable()->constrained()->onDelete('set null');
                $table->string('session_id')->unique();
                $table->enum('status', ['idle', 'arming', 'armed', 'taking_off', 'flying', 'landing', 'landed', 'emergency', 'disconnected'])->default('idle');
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->decimal('altitude', 8, 2)->default(0.00);
                $table->decimal('speed', 8, 2)->default(0.00);
                $table->decimal('heading', 5, 2)->default(0.00);
                $table->integer('battery_percentage')->default(100);
                $table->integer('signal_strength')->default(100);
                $table->integer('current_waypoint_index')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('ended_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drone_sessions');
    }
};

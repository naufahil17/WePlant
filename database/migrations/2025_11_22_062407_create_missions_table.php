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
            DB::statement('CREATE TABLE missions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                name VARCHAR(255) NOT NULL,
                description TEXT,
                status VARCHAR(255) DEFAULT "draft" CHECK(status IN ("draft", "saved", "active", "completed", "cancelled")),
                default_altitude DECIMAL(8,2) DEFAULT 50.00,
                default_speed DECIMAL(8,2) DEFAULT 5.00,
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )');
        } else {
            Schema::create('missions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->text('description')->nullable();
                $table->enum('status', ['draft', 'saved', 'active', 'completed', 'cancelled'])->default('draft');
                $table->decimal('default_altitude', 8, 2)->default(50.00);
                $table->decimal('default_speed', 8, 2)->default(5.00);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};

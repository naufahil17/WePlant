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
        // SQLite doesn't support ALTER TABLE for enum, so we need to recreate the table
        if (DB::getDriverName() === 'sqlite') {
            // Create new table with updated enum
            DB::statement('CREATE TABLE orders_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_number VARCHAR(255) UNIQUE NOT NULL,
                user_id INTEGER,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                phone VARCHAR(255) NOT NULL,
                address TEXT NOT NULL,
                city VARCHAR(255) NOT NULL,
                postal_code VARCHAR(255) NOT NULL,
                payment_method VARCHAR(255) DEFAULT "transfer",
                selected_bank VARCHAR(255),
                status VARCHAR(255) DEFAULT "pending" CHECK(status IN ("pending", "payment_confirmed", "processing", "shipped", "completed", "cancelled")),
                total DECIMAL(12,2) NOT NULL,
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id)
            )');

            // Copy data from old table
            DB::statement('INSERT INTO orders_new SELECT * FROM orders');

            // Drop old table
            DB::statement('DROP TABLE orders');

            // Rename new table
            DB::statement('ALTER TABLE orders_new RENAME TO orders');
        } else {
            // For other databases, use ALTER TABLE
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'payment_confirmed', 'processing', 'shipped', 'completed', 'cancelled') DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // Revert to original enum values
            DB::statement('CREATE TABLE orders_old (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_number VARCHAR(255) UNIQUE NOT NULL,
                user_id INTEGER,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                phone VARCHAR(255) NOT NULL,
                address TEXT NOT NULL,
                city VARCHAR(255) NOT NULL,
                postal_code VARCHAR(255) NOT NULL,
                payment_method VARCHAR(255) DEFAULT "transfer",
                selected_bank VARCHAR(255),
                status VARCHAR(255) DEFAULT "pending" CHECK(status IN ("pending", "processing", "shipped", "completed", "cancelled")),
                total DECIMAL(12,2) NOT NULL,
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id)
            )');

            // Copy data back (convert payment_confirmed to pending)
            DB::statement('INSERT INTO orders_old SELECT id, order_number, user_id, name, email, phone, address, city, postal_code, payment_method, selected_bank, 
                CASE WHEN status = "payment_confirmed" THEN "pending" ELSE status END as status,
                total, created_at, updated_at FROM orders');

            DB::statement('DROP TABLE orders');
            DB::statement('ALTER TABLE orders_old RENAME TO orders');
        } else {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'processing', 'shipped', 'completed', 'cancelled') DEFAULT 'pending'");
        }
    }
};

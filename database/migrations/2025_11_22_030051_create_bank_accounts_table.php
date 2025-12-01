<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama bank (BCA, Mandiri, BRI, BNI)
            $table->string('code'); // Kode bank (BCA, Mandiri, BRI, BNI)
            $table->string('account_number'); // Nomor rekening
            $table->string('account_name'); // Nama pemilik rekening
            $table->enum('type', ['bank_transfer', 'virtual_account'])->default('bank_transfer');
            $table->string('color')->nullable(); // Warna untuk icon (hex code)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};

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
        // Check if column already exists
        if (!Schema::hasColumn('products', 'product_code')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('product_code')->unique()->nullable()->after('id');
            });
            
            // Generate product_code for existing products using PHP
            $products = \App\Models\Product::whereNull('product_code')->get();
            $usedCodes = [];
            foreach ($products as $product) {
                do {
                    $productCode = 'PRD-' . strtoupper(\Illuminate\Support\Str::random(8));
                } while (in_array($productCode, $usedCodes) || \App\Models\Product::where('product_code', $productCode)->exists());
                
                $usedCodes[] = $productCode;
                $product->product_code = $productCode;
                $product->save();
            }
            
            // Make product_code required after populating
            Schema::table('products', function (Blueprint $table) {
                $table->string('product_code')->nullable(false)->change();
            });
        } else {
            // Column already exists, just ensure existing products have product_code
            $products = \App\Models\Product::whereNull('product_code')->get();
            $usedCodes = [];
            foreach ($products as $product) {
                do {
                    $productCode = 'PRD-' . strtoupper(\Illuminate\Support\Str::random(8));
                } while (in_array($productCode, $usedCodes) || \App\Models\Product::where('product_code', $productCode)->exists());
                
                $usedCodes[] = $productCode;
                $product->product_code = $productCode;
                $product->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('product_code');
        });
    }
};

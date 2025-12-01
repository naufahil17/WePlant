<?php

/**
 * Script untuk update URL produk dari port 8000 ke 8001
 * 
 * Cara pakai:
 * 1. Jalankan: php artisan tinker
 * 2. Copy-paste semua isi file ini
 * 3. Enter
 */

use App\Models\Product;

echo "🔄 Memulai update URL produk dari port 8000 ke 8001...\n\n";

$products = Product::all();
$updated = 0;
$skipped = 0;
$errors = 0;

foreach ($products as $product) {
    if (!$product->image) {
        echo "⏭️  Skipped product {$product->id} ({$product->name}) - Tidak ada gambar\n";
        $skipped++;
        continue;
    }
    
    $oldImage = $product->image;
    $newImage = $product->image;
    
    // Ganti port 8000 ke 8001
    if (strpos($newImage, ':8000') !== false) {
        $newImage = str_replace(':8000', ':8001', $newImage);
    }
    
    // Jika URL tidak lengkap atau relative, generate ulang
    if (!str_starts_with($newImage, 'http')) {
        // Extract nama file
        $fileName = basename($newImage);
        $fileName = preg_replace('/^(storage\/products\/|products\/)/', '', $fileName);
        $fileName = preg_replace('/^\/storage\/products\//', '', $fileName);
        
        // Generate URL baru dengan asset() helper
        $newImage = asset('storage/products/' . $fileName);
    }
    
    // Cek apakah URL berubah
    if ($oldImage !== $newImage) {
        try {
            $product->image = $newImage;
            $product->save();
            
            echo "✅ Updated product {$product->id} ({$product->name}):\n";
            echo "   OLD: {$oldImage}\n";
            echo "   NEW: {$newImage}\n\n";
            
            $updated++;
        } catch (\Exception $e) {
            echo "❌ Error updating product {$product->id}: {$e->getMessage()}\n\n";
            $errors++;
        }
    } else {
        echo "⏭️  Skipped product {$product->id} ({$product->name}) - URL sudah benar\n";
        $skipped++;
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "📊 RINGKASAN:\n";
echo "   ✅ Updated: {$updated} produk\n";
echo "   ⏭️  Skipped: {$skipped} produk\n";
echo "   ❌ Errors: {$errors} produk\n";
echo str_repeat("=", 60) . "\n\n";

if ($updated > 0) {
    echo "✨ Semua URL produk berhasil diupdate ke port 8001!\n";
    echo "   Refresh halaman toko untuk melihat perubahan.\n";
} else {
    echo "ℹ️  Tidak ada produk yang perlu diupdate.\n";
}


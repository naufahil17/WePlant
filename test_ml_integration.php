<?php

/**
 * Script Testing ML Integration
 * 
 * Cara menjalankan:
 * php artisan tinker
 * > require 'test_ml_integration.php';
 */

use App\Services\MlApiService;
use App\Models\Scan;

echo "\n=== TESTING ML INTEGRATION ===\n\n";

// Test 1: ML API Connection
echo "1. Testing ML API Connection...\n";
$ml = new MlApiService();
$isAvailable = $ml->isAvailable();
echo "   Result: " . ($isAvailable ? "✅ PASS" : "❌ FAIL") . "\n";
echo "   API URL: " . config('services.ml_api.url') . "\n\n";

if (!$isAvailable) {
    echo "⚠️  ML API tidak tersedia. Pastikan FastAPI berjalan di http://127.0.0.1:8000\n\n";
    return;
}

// Test 2: Get Targets
echo "2. Testing Get Targets...\n";
try {
    $targets = $ml->getTargets();
    echo "   Result: ✅ PASS\n";
    echo "   Targets count: " . count($targets) . "\n\n";
} catch (Exception $e) {
    echo "   Result: ❌ FAIL\n";
    echo "   Error: " . $e->getMessage() . "\n\n";
}

// Test 3: Report Detection
echo "3. Testing Report Detection...\n";
try {
    $result = $ml->reportDetection(-6.2088, 106.8456, 2);
    echo "   Result: ✅ PASS\n";
    echo "   Response: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
} catch (Exception $e) {
    echo "   Result: ❌ FAIL\n";
    echo "   Error: " . $e->getMessage() . "\n\n";
}

// Test 4: Check Database Scans
echo "4. Testing Database Scans...\n";
$scansWithML = Scan::where('detection_count', '>', 0)->count();
$totalScans = Scan::count();
echo "   Total scans: $totalScans\n";
echo "   Scans with ML data: $scansWithML\n";
echo "   Result: " . ($scansWithML > 0 ? "✅ PASS" : "⚠️  No ML data yet") . "\n\n";

// Test 5: Check Latest Scan
echo "5. Testing Latest Scan...\n";
$latestScan = Scan::latest()->first();
if ($latestScan) {
    echo "   Latest scan ID: " . $latestScan->scan_id . "\n";
    echo "   Detection count: " . ($latestScan->detection_count ?? 'N/A') . "\n";
    echo "   Detection type: " . ($latestScan->detection_type ?? 'N/A') . "\n";
    echo "   ML Model: " . ($latestScan->ml_model_version ?? 'N/A') . "\n";
    echo "   Result: ✅ PASS\n\n";
} else {
    echo "   Result: ⚠️  No scans found\n\n";
}

// Test 6: Test Image Detection (if test image exists)
echo "6. Testing Image Detection...\n";
$testImagePath = base_path('Dataset/test_images/brownspots-111.jpg');
if (file_exists($testImagePath)) {
    try {
        $result = $ml->detectImage($testImagePath, -6.2088, 106.8456);
        echo "   Result: ✅ PASS\n";
        echo "   Detections: " . count($result['detections'] ?? []) . "\n";
        if (isset($result['fallback'])) {
            echo "   ⚠️  Using fallback (FastAPI /detect endpoint not available)\n";
        }
        echo "\n";
    } catch (Exception $e) {
        echo "   Result: ❌ FAIL\n";
        echo "   Error: " . $e->getMessage() . "\n\n";
    }
} else {
    echo "   Result: ⚠️  Test image not found\n";
    echo "   Path: $testImagePath\n\n";
}

echo "=== TESTING COMPLETE ===\n";
echo "\nNext steps:\n";
echo "1. Test auto scan dari browser: /farmer/drone-control\n";
echo "2. Check results di: /farmer/drone\n";
echo "3. Monitor logs: storage/logs/laravel.log\n";




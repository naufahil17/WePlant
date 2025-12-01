<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class MlDetectionService
{
    protected $apiBaseUrl;
    protected $timeout;

    public function __construct()
    {
        $this->apiBaseUrl = config('services.ml_detection.url', 'http://127.0.0.1:8000');
        $this->timeout = config('services.ml_detection.timeout', 60); // ML inference bisa lebih lama
    }

    /**
     * Check if ML API is available
     * 
     * @return bool
     */
    public function isAvailable(): bool
    {
        try {
            $response = Http::timeout(5)->get("{$this->apiBaseUrl}/health");
            
            if ($response->successful()) {
                $data = $response->json();
                return isset($data['model_loaded']) && $data['model_loaded'] === true;
            }
            
            return false;
        } catch (Exception $e) {
            Log::warning('ML Detection API health check failed', [
                'error' => $e->getMessage(),
                'url' => $this->apiBaseUrl
            ]);
            return false;
        }
    }

    /**
     * Detect objects in image
     * 
     * @param string $imagePath Path to image file
     * @param float|null $latitude Optional latitude coordinate
     * @param float|null $longitude Optional longitude coordinate
     * @param float $confidenceThreshold Confidence threshold (0.0 - 1.0)
     * @return array Detection results
     * @throws Exception
     */
    public function detectImage(
        string $imagePath,
        ?float $latitude = null,
        ?float $longitude = null,
        float $confidenceThreshold = 0.5
    ): array {
        // Check if image exists
        if (!file_exists($imagePath)) {
            throw new Exception("Image file not found: {$imagePath}");
        }

        // Check if API is available
        if (!$this->isAvailable()) {
            throw new Exception("ML Detection API is not available");
        }

        try {
            // Prepare multipart request
            $response = Http::timeout($this->timeout)
                ->attach('file', file_get_contents($imagePath), basename($imagePath))
                ->asMultipart()
                ->post("{$this->apiBaseUrl}/detect", [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'confidence_threshold' => $confidenceThreshold,
                ]);

            if (!$response->successful()) {
                $error = $response->json()['detail'] ?? 'Unknown error';
                throw new Exception("ML Detection API error: {$error}");
            }

            $data = $response->json();
            
            Log::info('ML Detection successful', [
                'image' => basename($imagePath),
                'detection_count' => $data['summary']['count'] ?? 0,
                'latitude' => $latitude,
                'longitude' => $longitude
            ]);

            return $data;

        } catch (Exception $e) {
            Log::error('ML Detection failed', [
                'error' => $e->getMessage(),
                'image_path' => $imagePath,
                'latitude' => $latitude,
                'longitude' => $longitude
            ]);
            throw $e;
        }
    }

    /**
     * Detect objects from base64 encoded image
     * 
     * @param string $base64Image Base64 encoded image string
     * @param float|null $latitude Optional latitude coordinate
     * @param float|null $longitude Optional longitude coordinate
     * @param float $confidenceThreshold Confidence threshold
     * @return array Detection results
     * @throws Exception
     */
    public function detectFromBase64(
        string $base64Image,
        ?float $latitude = null,
        ?float $longitude = null,
        float $confidenceThreshold = 0.5
    ): array {
        // Decode base64 to temporary file
        $imageData = base64_decode($base64Image);
        $tempPath = sys_get_temp_dir() . '/' . uniqid('ml_detect_') . '.jpg';
        
        try {
            file_put_contents($tempPath, $imageData);
            
            $result = $this->detectImage($tempPath, $latitude, $longitude, $confidenceThreshold);
            
            return $result;
        } finally {
            // Clean up temporary file
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }

    /**
     * Format detection results for Laravel Scan model
     * 
     * @param array $detectionResult Raw detection result from API
     * @return array Formatted data for Scan model
     */
    public function formatDetectionForScan(array $detectionResult): array
    {
        $summary = $detectionResult['summary'] ?? [];
        
        return [
            'detection_count' => $summary['count'] ?? 0,
            'detection_type' => $summary['type'] ?? null,
            'confidence' => ($summary['average_confidence'] ?? 0) * 100, // Convert to percentage
            'ml_model_version' => 'yolov8-best',
            'detection_data' => json_encode($detectionResult['detections'] ?? []), // Store full detection data as JSON
        ];
    }

    /**
     * Detect objects in camera feed frame (for real-time detection)
     * Returns detection results with overlay image
     * 
     * @param string $imagePath Path to image file or base64 image data
     * @param float $confidenceThreshold Confidence threshold
     * @param bool $isBase64 Whether the image is base64 encoded
     * @return array Detection results with overlay image
     * @throws Exception
     */
    public function detectCameraFeed(
        string $imagePath,
        float $confidenceThreshold = 0.5,
        bool $isBase64 = false
    ): array {
        // Check if API is available
        if (!$this->isAvailable()) {
            throw new Exception("ML Detection API is not available");
        }

        try {
            $fileContent = $isBase64 ? base64_decode($imagePath) : file_get_contents($imagePath);
            $fileName = $isBase64 ? 'frame.jpg' : basename($imagePath);

            // Prepare multipart request
            $response = Http::timeout($this->timeout)
                ->attach('file', $fileContent, $fileName)
                ->asMultipart()
                ->post("{$this->apiBaseUrl}/detect-camera-feed", [
                    'confidence_threshold' => $confidenceThreshold,
                ]);

            if (!$response->successful()) {
                $error = $response->json()['detail'] ?? 'Unknown error';
                throw new Exception("ML Detection API error: {$error}");
            }

            return $response->json();

        } catch (Exception $e) {
            Log::error('Camera feed detection failed', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get API status information
     * 
     * @return array Status information
     */
    public function getStatus(): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->apiBaseUrl}/health");
            
            if ($response->successful()) {
                return $response->json();
            }
            
            return [
                'status' => 'unavailable',
                'model_loaded' => false,
                'error' => 'API not responding'
            ];
        } catch (Exception $e) {
            return [
                'status' => 'unavailable',
                'model_loaded' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}


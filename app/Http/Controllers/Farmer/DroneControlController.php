<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\DroneSession;
use App\Models\Mission;
use App\Models\Scan;
use App\Services\MlDetectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DroneControlController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('farmer');
    }

    /**
     * Display drone control dashboard
     */
    public function index()
    {
        $user = auth()->user();
        $missions = Mission::where('user_id', $user->id)
            ->whereIn('status', ['saved', 'draft', 'active'])
            ->with('waypoints')
            ->has('waypoints')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('farmer.drone-control.index', compact('missions'));
    }

    /**
     * Get real-time drone status
     */
    public function status()
    {
        $session = DroneSession::where('user_id', auth()->id())
            ->whereIn('status', ['armed', 'taking_off', 'flying', 'landing'])
            ->latest()
            ->first();
        
        if (!$session) {
            // No active session - return idle with full battery and user's garden location
            $user = auth()->user();
            $homeLat = $user->latitude ?? -6.2088;
            $homeLng = $user->longitude ?? 106.8456;
            
            return response()->json([
                'status' => 'idle',
                'message' => 'Tidak ada session aktif',
                'battery_percentage' => 100.0,
                'latitude' => $homeLat,
                'longitude' => $homeLng,
                'altitude' => 0,
                'speed' => 0,
                'heading' => 0,
                'signal_strength' => 100,
            ]);
        }
        
        // Check for armed timeout (5 minutes) - auto disarm if not used
        if ($session->status === 'armed') {
            $minutesSinceArmed = now()->diffInMinutes($session->started_at ?? $session->created_at);
            if ($minutesSinceArmed >= 5) {
                // Auto disarm after 5 minutes of inactivity
                $session->status = 'idle';
                $session->battery_percentage = 100.0;
                $session->save();
                
                return response()->json([
                    'status' => 'idle',
                    'message' => 'Drone otomatis di-disarm karena tidak digunakan selama 5 menit',
                    'battery_percentage' => 100.0,
                    'latitude' => $session->latitude ? (float)$session->latitude : null,
                    'longitude' => $session->longitude ? (float)$session->longitude : null,
                    'altitude' => $session->altitude ? (float)$session->altitude : 0,
                    'speed' => $session->speed ? (float)$session->speed : 0,
                    'heading' => $session->heading ? (float)$session->heading : 0,
                    'signal_strength' => $session->signal_strength ?? 100,
                ]);
            }
        }
        
        // Simulate status transitions
        try {
            $this->simulateStatusTransition($session);
        } catch (\Exception $e) {
            \Log::error('Error in simulateStatusTransition: ' . $e->getMessage());
        }
        
        // Refresh session to get latest status
        $session->refresh();
        
        // Simulate auto scan if flying in scan mode
        if ($session->status === 'flying' && $session->scan_mode === 'auto_scan') {
            try {
                $this->simulateAutoScan($session);
                $session->refresh(); // Refresh again after auto scan
            } catch (\Exception $e) {
                \Log::error('Error in simulateAutoScan: ' . $e->getMessage());
            }
        }
        
        // Simulate mission execution if flying with mission
        if ($session->status === 'flying' && $session->mission_id) {
            try {
                $this->simulateMissionExecution($session);
                $session->refresh(); // Refresh again after mission execution
            } catch (\Exception $e) {
                \Log::error('Error in simulateMissionExecution: ' . $e->getMessage());
            }
        }
        
        // Simulate battery drain (only when flying, taking off, or landing)
        if (in_array($session->status, ['flying', 'taking_off', 'landing'])) {
            try {
                $this->simulateBatteryDrain($session);
                $session->refresh(); // Refresh after battery drain
            } catch (\Exception $e) {
                \Log::error('Error in simulateBatteryDrain: ' . $e->getMessage());
            }
        }
        
        // Battery charging removed - mission completes automatically and sets battery to 100%
        
        return response()->json([
            'session_id' => $session->session_id,
            'status' => $session->status,
            'latitude' => $session->latitude ? (float)$session->latitude : null,
            'longitude' => $session->longitude ? (float)$session->longitude : null,
            'altitude' => $session->altitude ? (float)$session->altitude : 0,
            'speed' => $session->speed ? (float)$session->speed : 0,
            'heading' => $session->heading ? (float)$session->heading : 0,
            'battery_percentage' => round((float)$session->battery_percentage, 1),
            'signal_strength' => (int)$session->signal_strength,
            'current_waypoint_index' => $session->current_waypoint_index ? (int)$session->current_waypoint_index : 0,
            'mission_id' => $session->mission_id,
            'scan_mode' => $session->scan_mode,
            'scan_progress' => $session->scan_progress ? (int)$session->scan_progress : 0,
        ]);
    }

    /**
     * Simulate status transitions
     * Simplified version without complex time calculations
     */
    private function simulateStatusTransition($session)
    {
        // Handle taking_off -> flying transition
        if ($session->status === 'taking_off') {
            $currentAltitude = (float)($session->altitude ?? 0);
            
            // Determine target altitude
            $targetAltitude = 30.0; // Default altitude
            if ($session->mission_id) {
                $mission = Mission::find($session->mission_id);
                if ($mission) {
                    $targetAltitude = (float)($mission->default_altitude ?? 30.0);
                }
            } elseif ($session->scan_mode === 'auto_scan') {
                $targetAltitude = 30.0;
            }
            
            // SIMPLIFIED APPROACH: Use created_at or started_at (which don't change)
            // These timestamps don't change when we update altitude, so they're reliable
            $takeoffStartTime = $session->started_at ?? $session->created_at;
            
            if (!$takeoffStartTime) {
                // If neither exists, this is a critical error - force transition
                \Log::error('Critical: No takeoff start time found for session', [
                    'session_id' => $session->session_id,
                    'status' => $session->status
                ]);
                // Force transition to flying
                $newSpeed = $session->scan_mode === 'auto_scan' ? 3.0 : 5.0;
                $session->update([
                    'status' => 'flying',
                    'altitude' => $targetAltitude,
                    'speed' => $newSpeed > 0 ? $newSpeed : 5.0,
                ]);
                if ($session->mission_id) {
                    $session->update(['current_waypoint_index' => 0]);
                }
                return;
            }
            
            // Calculate time difference
            $secondsSinceTakeoff = 0;
            try {
                if ($takeoffStartTime instanceof \Carbon\Carbon) {
                    $secondsSinceTakeoff = now()->diffInSeconds($takeoffStartTime);
                } else {
                    $takeoffStartTime = \Carbon\Carbon::parse($takeoffStartTime);
                    $secondsSinceTakeoff = now()->diffInSeconds($takeoffStartTime);
                }
            } catch (\Exception $e) {
                \Log::error('Error calculating takeoff time', [
                    'session_id' => $session->session_id,
                    'error' => $e->getMessage()
                ]);
                // Force transition after error
                $secondsSinceTakeoff = 4;
            }
            
            // Transition conditions (simplified):
            // 1. If altitude >= 90% of target, transition immediately
            // 2. If 3+ seconds have passed, transition immediately
            // 3. Otherwise, increase altitude
            
            if ($currentAltitude >= $targetAltitude * 0.90 || $secondsSinceTakeoff >= 3) {
                // Transition to flying
                $newSpeed = $session->scan_mode === 'auto_scan' ? 3.0 : 5.0;
                if ($newSpeed <= 0) {
                    $newSpeed = 5.0;
                }
                
                $updateData = [
                    'status' => 'flying',
                    'altitude' => $targetAltitude,
                    'speed' => $newSpeed,
                ];
                
                if ($session->mission_id) {
                    $updateData['current_waypoint_index'] = 0;
                }
                
                $session->update($updateData);
            } else {
                // Gradually increase altitude during takeoff
                // Use time-based progress: 0 to target over 3 seconds
                $takeoffProgress = min(1.0, max(0.0, $secondsSinceTakeoff / 3));
                $calculatedAltitude = $targetAltitude * $takeoffProgress;
                
                // CRITICAL FIX: Force minimum increase per update to prevent stuck
                // Each update happens every ~2 seconds, so we need at least 10m increase
                $minIncrease = 10.0; // Minimum 10 meters per update
                $newAltitude = max($currentAltitude + $minIncrease, $calculatedAltitude);
                
                // Don't exceed target altitude
                if ($newAltitude > $targetAltitude) {
                    $newAltitude = $targetAltitude;
                }
                
                // Force minimum altitude if stuck at 0
                if ($currentAltitude < 1 && $newAltitude < 1) {
                    $newAltitude = 10; // Jump to 10 meters immediately
                }
                
                // Ensure we're always making progress
                if ($newAltitude <= $currentAltitude && $currentAltitude < $targetAltitude) {
                    $newAltitude = min($currentAltitude + 10, $targetAltitude);
                }
                
                $session->update(['altitude' => $newAltitude]);
            }
        }
        
        // Handle landing -> landed transition
        if ($session->status === 'landing') {
            $user = auth()->user();
            $homeLat = $user->latitude ?? -6.2088;
            $homeLng = $user->longitude ?? 106.8456;
            
            $currentLat = (float)($session->latitude ?? $homeLat);
            $currentLng = (float)($session->longitude ?? $homeLng);
            $currentAlt = (float)($session->altitude ?? 0);
            
            // Calculate distance to home
            $distanceToHome = $this->calculateDistance($currentLat, $currentLng, $homeLat, $homeLng);
            
            // First, return to home position if not already there
            // IMPORTANT: Keep altitude constant while returning, only descend after reaching home
            if ($distanceToHome > 10) {
                // Move towards home (keep altitude constant during return)
                $speed = 3.0;
                $updateInterval = 2;
                $moveDistanceMeters = $speed * $updateInterval;
                
                $bearing = $this->calculateBearing($currentLat, $currentLng, $homeLat, $homeLng);
                $bearingRad = deg2rad($bearing);
                
                $latDistanceDegrees = $moveDistanceMeters / 111000;
                $cosLat = cos(deg2rad($currentLat));
                if ($cosLat == 0 || abs($cosLat) < 0.01) {
                    $cosLat = 0.01;
                }
                $lonDistanceDegrees = $moveDistanceMeters / (111000 * abs($cosLat));
                
                $newLat = $currentLat + ($latDistanceDegrees * cos($bearingRad));
                $newLng = $currentLng + ($lonDistanceDegrees * sin($bearingRad));
                
                // Validate coordinates
                $newLat = max(-90, min(90, $newLat));
                $newLng = max(-180, min(180, $newLng));
                
                // If very close, snap to home
                $distanceToHome = $this->calculateDistance($newLat, $newLng, $homeLat, $homeLng);
                if ($distanceToHome < 10) {
                    $newLat = $homeLat;
                    $newLng = $homeLng;
                }
                
                // CRITICAL: Keep altitude constant while returning to home
                // Only decrease altitude after reaching home position
                $newAlt = $currentAlt; // Keep current altitude
                
                $session->update([
                    'latitude' => $newLat,
                    'longitude' => $newLng,
                    'altitude' => $newAlt, // Keep altitude constant
                    'speed' => $speed,
                    'heading' => $bearing,
                ]);
            } else {
                // Already at home position, now descend
                if ($currentAlt <= 1) {
                    // Check if this landing is from auto scan (scan_mode is null and no mission_id)
                    // When stopAutoScan is called, scan_mode is set to null
                    // So if scan_mode is null and no mission_id, it means auto scan was stopped
                    // In this case, set status to idle immediately (no charging needed)
                    $isFromAutoScan = ($session->scan_mode === null && !$session->mission_id);
                    
                    if ($isFromAutoScan) {
                        // Auto scan was stopped, set to idle immediately
                        $session->update([
                            'status' => 'idle',
                            'altitude' => 0,
                            'speed' => 0,
                            'latitude' => $homeLat,
                            'longitude' => $homeLng,
                            'ended_at' => now(),
                        ]);
                    } else {
                        // Normal landing (from mission), set to idle immediately (mission completed)
                        // Mark mission as completed if exists
                        if ($session->mission_id) {
                            $mission = Mission::find($session->mission_id);
                            if ($mission && $mission->status === 'active') {
                                $mission->update(['status' => 'completed']);
                            }
                        }
                        
                        // Set to idle, battery to 100%, return to home position
                        $session->update([
                            'status' => 'idle',
                            'altitude' => 0,
                            'speed' => 0,
                            'latitude' => $homeLat,
                            'longitude' => $homeLng,
                            'battery_percentage' => 100.0, // Fully recharge battery
                            'ended_at' => now(),
                        ]);
                    }
                } else {
                    // Simulate descending (2 m per update, ~2 seconds)
                    $newAltitude = max(0, $currentAlt - 2);
                    $session->update([
                        'altitude' => $newAltitude,
                        'latitude' => $homeLat,
                        'longitude' => $homeLng,
                    ]);
                }
            }
        }
    }

    /**
     * Simulate battery drain based on status
     */
    private function simulateBatteryDrain($session)
    {
        $battery = (float)$session->battery_percentage;
        
        if ($battery <= 0) {
            return; // Already depleted
        }
        
        // Drain rates per update (each update is ~2 seconds)
        // - Taking off: 0.02% per update
        // - Flying: 0.01% per update
        // - Landing: 0.015% per update
        // - Idle/Armed: 0.005% per update
        $drainRate = 0.005; // Default minimal drain for idle/armed
        switch ($session->status) {
            case 'taking_off':
                $drainRate = 0.02;
                break;
            case 'flying':
                $drainRate = 0.01;
                break;
            case 'landing':
                $drainRate = 0.015;
                break;
        }
        
        $newBattery = max(0.0, $battery - $drainRate);
        $session->update(['battery_percentage' => round($newBattery, 1)]);
        
        // Emergency landing if battery too low
        if ($newBattery < 5.0 && in_array($session->status, ['flying', 'taking_off'])) {
            $session->update(['status' => 'landing']);
        }
    }

    /**
     * Simulate battery charging when landed
     */
    private function simulateBatteryCharging($session)
    {
        $battery = (float)$session->battery_percentage;
        
        if ($battery >= 100.0) {
            return; // Already fully charged
        }
        
        // Charge at 0.2% per update (~2 seconds)
        $chargeRate = 0.2;
        $newBattery = min(100.0, $battery + $chargeRate);
        $session->update(['battery_percentage' => round($newBattery, 1)]);
    }

    /**
     * Arm drone - prepare for flight
     */
    public function arm(Request $request)
    {
        // Check if there's already an active session
        $existingSession = DroneSession::where('user_id', auth()->id())
            ->whereIn('status', ['armed', 'taking_off', 'flying', 'landing'])
            ->first();
        
        if ($existingSession) {
            // If already armed, return success
            if ($existingSession->status === 'armed') {
                return response()->json([
                    'success' => true,
                    'message' => 'Drone sudah di-arm',
                    'session_id' => $existingSession->session_id,
                    'status' => 'armed'
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Drone sudah dalam session aktif dengan status: ' . $existingSession->status
            ], 400);
        }
        
        // Create new session directly with 'armed' status
        $session = DroneSession::create([
            'user_id' => auth()->id(),
            'session_id' => 'DRONE-' . Str::random(8),
            'status' => 'armed', // Directly set to armed
            'latitude' => auth()->user()->latitude ?? -6.2088,
            'longitude' => auth()->user()->longitude ?? 106.8456,
            'altitude' => 0,
            'speed' => 0,
            'heading' => 0,
            'battery_percentage' => 100.0,
            'signal_strength' => 100,
            'started_at' => now(),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Drone berhasil di-arm dan siap untuk take off',
            'session_id' => $session->session_id,
            'status' => 'armed'
        ]);
    }

    /**
     * Disarm drone - cancel armed status
     */
    public function disarm(Request $request)
    {
        $session = DroneSession::where('user_id', auth()->id())
            ->where('status', 'armed')
            ->latest()
            ->first();
        
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada drone yang sedang di-arm'
            ], 400);
        }
        
        // Set status to idle and reset battery
        $session->status = 'idle';
        $session->battery_percentage = 100.0;
        $session->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Drone berhasil di-disarm',
            'status' => 'idle'
        ]);
    }

    /**
     * Start Mission - automatically take off, execute mission, return home, and land
     */
    public function startMission(Request $request, $missionId)
    {
        $mission = Mission::where('user_id', auth()->id())
            ->with('waypoints')
            ->findOrFail($missionId);
        
        if ($mission->waypoints->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Mission tidak memiliki waypoint'
            ], 400);
        }
        
        // Check if there's already an active session
        $existingSession = DroneSession::where('user_id', auth()->id())
            ->whereIn('status', ['armed', 'taking_off', 'flying', 'landing'])
            ->first();
        
        $user = auth()->user();
        $homeLat = $user->latitude ?? -6.2088;
        $homeLng = $user->longitude ?? 106.8456;
        
        if (!$existingSession) {
            // Create new session starting from user's location
            $session = DroneSession::create([
                'user_id' => auth()->id(),
                'mission_id' => $mission->id,
                'session_id' => 'DRONE-' . Str::random(8),
                'status' => 'taking_off', // Start with takeoff
                'latitude' => $homeLat,
                'longitude' => $homeLng,
                'altitude' => 0, // Start on ground
                'speed' => 0,
                'heading' => 0,
                'battery_percentage' => 100.0,
                'signal_strength' => 100,
                'current_waypoint_index' => 0,
                'started_at' => now(), // Set started_at to track takeoff time
            ]);
        } else {
            $session = $existingSession;
            // Start mission: automatically take off, then execute mission
            $session->update([
                'mission_id' => $mission->id,
                'status' => 'taking_off', // Start with takeoff
                'current_waypoint_index' => 0,
                'latitude' => $homeLat,
                'longitude' => $homeLng,
                'altitude' => 0,
                'started_at' => now(), // Set started_at to track takeoff time
            ]);
        }
        
        $mission->update(['status' => 'active']);
        
        return response()->json([
            'success' => true,
            'message' => 'Mission dimulai. Drone akan otomatis take off, melakukan spray ke semua titik, dan kembali ke titik awal untuk landing.',
            'session_id' => $session->session_id,
            'mission_id' => $mission->id,
            'status' => 'taking_off',
            'waypoints' => $mission->waypoints->map(function ($wp) {
                return [
                    'id' => $wp->id,
                    'sequence' => $wp->sequence,
                    'latitude' => (float)$wp->latitude,
                    'longitude' => (float)$wp->longitude,
                    'altitude' => (float)$wp->altitude,
                    'action' => $wp->action,
                ];
            }),
        ]);
    }

    /**
     * Stop Mission - return home and land
     */
    public function stopMission(Request $request)
    {
        $session = DroneSession::where('user_id', auth()->id())
            ->whereIn('status', ['flying', 'taking_off'])
            ->latest()
            ->first();
        
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada mission yang aktif'
            ], 400);
        }
        
        // Update mission status
        if ($session->mission_id) {
            $mission = Mission::find($session->mission_id);
            if ($mission) {
                $mission->update(['status' => 'saved']);
            }
        }
        
        // Initiate landing sequence
        $session->update([
            'status' => 'landing', // Initiate landing sequence
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Mission dihentikan. Drone kembali ke titik awal dan landing.',
            'status' => 'landing',
        ]);
    }

    /**
     * Continue Flight - resume mission after charging
     */
    public function continueFlight(Request $request)
    {
        $session = DroneSession::where('user_id', auth()->id())
            ->where('status', 'landed')
            ->latest()
            ->first();
        
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada session yang sudah landed'
            ], 400);
        }
        
        if ((float)$session->battery_percentage < 100.0) {
            return response()->json([
                'success' => false,
                'message' => 'Battery belum penuh. Tunggu hingga 100.0%'
            ], 400);
        }
        
        if (!$session->mission_id) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada mission untuk dilanjutkan'
            ], 400);
        }
        
        $mission = Mission::find($session->mission_id);
        if (!$mission) {
            return response()->json([
                'success' => false,
                'message' => 'Mission tidak ditemukan'
            ], 400);
        }
        
        $targetAltitude = (float)($mission->default_altitude ?? 30.0);
        $currentWpIndex = $session->current_waypoint_index ?? 0;
        
        // Continue from last waypoint
        $session->update([
            'status' => 'flying',
            'altitude' => $targetAltitude, // Set to mission altitude or default 10m
            'speed' => 0, // Will be set by mission execution
            'current_waypoint_index' => $currentWpIndex, // Continue from last waypoint
            // Keep current position (latitude, longitude)
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Drone langsung melanjutkan terbang',
            'status' => 'flying',
            'battery_percentage' => 100.0,
            'altitude' => $targetAltitude
        ]);
    }

    /**
     * Done - Complete session and recharge battery
     * Changes status to idle and sets battery to 100%
     */
    public function done(Request $request)
    {
        $session = DroneSession::where('user_id', auth()->id())
            ->where('status', 'landed')
            ->latest()
            ->first();
        
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada session yang sudah landed'
            ], 400);
        }
        
        // Mark mission as completed if exists
        if ($session->mission_id) {
            $mission = Mission::find($session->mission_id);
            if ($mission && $mission->status === 'active') {
                $mission->update(['status' => 'completed']);
            }
        }
        
        // Get home position (starting position when first armed)
        // Use user's default location as home position
        $user = auth()->user();
        $homeLat = $user->latitude ?? -6.2088; // Default Jakarta
        $homeLng = $user->longitude ?? 106.8456;
        
        // Update session: status to idle, battery to 100%, return to home position, set ended_at
        $session->update([
            'status' => 'idle',
            'latitude' => $homeLat,
            'longitude' => $homeLng,
            'altitude' => 0,
            'speed' => 0,
            'heading' => 0,
            'ended_at' => now(),
            'battery_percentage' => 100.0, // Fully recharge battery
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Session selesai. Drone kembali ke titik awal dan battery telah diisi ulang ke 100.0%',
            'status' => 'idle',
            'battery_percentage' => 100.0,
            'latitude' => $homeLat,
            'longitude' => $homeLng,
            'altitude' => 0
        ]);
    }

    /**
     * Start auto scan mode - drone will automatically scan the garden area
     */
    public function startAutoScan(Request $request)
    {
        $user = auth()->user();
        
        // Check if there's already an active session
        $existingSession = DroneSession::where('user_id', $user->id)
            ->whereIn('status', ['armed', 'taking_off', 'flying', 'landing'])
            ->first();
        
        if ($existingSession && $existingSession->status !== 'armed') {
            return response()->json([
                'success' => false,
                'message' => 'Drone sedang dalam operasi lain. Silakan selesaikan operasi terlebih dahulu.'
            ], 400);
        }
        
        // Get user's garden location or use default
        $homeLat = $user->latitude ?? -6.2088;
        $homeLng = $user->longitude ?? 106.8456;
        
        // Calculate scan boundary (default: 500m x 500m area around home)
        // User can provide custom boundary in request
        $boundary = $request->input('boundary', null);
        if (!$boundary) {
            // Default boundary: 500m x 500m square
            $boundary = [
                'north' => $homeLat + 0.0045, // ~500m north
                'south' => $homeLat - 0.0045, // ~500m south
                'east' => $homeLng + 0.0045,  // ~500m east
                'west' => $homeLng - 0.0045,  // ~500m west
            ];
        }
        
        // Create or update session for auto scan
        if ($existingSession && $existingSession->status === 'armed') {
            $session = $existingSession;
            // Start auto scan: automatically take off first
            $session->update([
                'scan_mode' => 'auto_scan',
                'scan_boundary' => json_encode($boundary),
                'scan_progress' => 0,
                'status' => 'taking_off', // Start with takeoff
                'latitude' => $homeLat, // Ensure position is set
                'longitude' => $homeLng, // Ensure position is set
                'altitude' => 0, // Start on ground
                'speed' => 0,
                'heading' => 90, // Start heading east
                'started_at' => now(), // Set started_at to track takeoff time
            ]);
        } else {
            $session = DroneSession::create([
                'user_id' => $user->id,
                'session_id' => 'SCAN-' . Str::random(8),
                'status' => 'taking_off', // Start with takeoff
                'scan_mode' => 'auto_scan',
                'scan_boundary' => json_encode($boundary),
                'scan_progress' => 0,
                'latitude' => $homeLat,
                'longitude' => $homeLng,
                'altitude' => 0, // Start on ground
                'speed' => 0,
                'heading' => 90, // Start heading east
                'battery_percentage' => 100.0,
                'signal_strength' => 100,
                'started_at' => now(), // Set started_at to track takeoff time
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Auto scan dimulai. Drone akan otomatis take off dan melakukan scan.',
            'session_id' => $session->session_id,
            'status' => 'taking_off',
            'scan_mode' => 'auto_scan',
            'boundary' => $boundary,
        ]);
    }

    /**
     * Stop auto scan - return home and land, then create mission from detected scans
     */
    public function stopAutoScan(Request $request)
    {
        $session = DroneSession::where('user_id', auth()->id())
            ->where('scan_mode', 'auto_scan')
            ->where('status', 'flying')
            ->latest()
            ->first();
        
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada auto scan yang aktif'
            ], 400);
        }
        
        $user = auth()->user();
        $homeLat = $user->latitude ?? -6.2088;
        $homeLng = $user->longitude ?? 106.8456;
        
        // Get detected scans from this auto scan session (scans created during this session)
        // Get scans created in the last 30 minutes (during auto scan)
        $detectedScans = Scan::where('user_id', auth()->id())
            ->where('status', 'detected')
            ->where('scan_time', '>=', $session->started_at ?? now()->subMinutes(30))
            ->orderBy('scan_time', 'asc') // Order by scan_time ascending for logical waypoint sequence
            ->get();
        
        $mission = null;
        if ($detectedScans->count() > 0) {
            // Create mission automatically from detected scans
            $mission = $this->createMissionFromScans($detectedScans);
            
            // Mark scans as processed (optional, or keep as 'detected' for history)
            // Scan::whereIn('id', $detectedScans->pluck('id'))->update(['status' => 'processed']);
        }
        
        // Stop scan mode and return to home, then landing
        $session->update([
            'scan_mode' => null,
            'status' => 'landing', // Start returning home and landing
            'speed' => 3, // Set speed for returning
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Auto scan dihentikan. Drone kembali ke titik awal dan landing.' . ($mission ? ' Mission planner otomatis dibuat dari ' . $detectedScans->count() . ' titik yang terdeteksi.' : ''),
            'session_id' => $session->session_id,
            'status' => 'landing',
            'mission_id' => $mission ? $mission->id : null,
            'detected_count' => $detectedScans->count()
        ]);
    }
    
    /**
     * Create mission automatically from detected scans
     */
    private function createMissionFromScans($scans)
    {
        $user = auth()->user();
        
        if ($scans->isEmpty()) {
            return null;
        }
        
        // Create mission with descriptive name
        $missionName = 'Auto Mission - ' . $scans->count() . ' Titik - ' . now()->format('d/m/Y H:i');
        $mission = Mission::create([
            'user_id' => $user->id,
            'name' => $missionName,
            'description' => 'Mission otomatis dibuat dari ' . $scans->count() . ' titik yang terdeteksi saat auto scan pada ' . now()->format('d F Y H:i:s'),
            'status' => 'saved',
            'default_altitude' => 30.0,
            'default_speed' => 5.0,
        ]);
        
        // Create waypoints from scans
        // Order by scan_time to maintain logical sequence
        $sequenceIndex = 0;
        foreach ($scans as $scan) {
            \App\Models\Waypoint::create([
                'mission_id' => $mission->id,
                'sequence' => $sequenceIndex,
                'latitude' => (float)$scan->latitude,
                'longitude' => (float)$scan->longitude,
                'altitude' => 30.0,
                'speed' => 5.0,
                'action' => 'spray',
                'delay_seconds' => 0,
                'notes' => 'Auto-generated from scan: ' . ($scan->scan_id ?? 'N/A') . ' (Confidence: ' . number_format($scan->confidence, 1) . '%)',
            ]);
            $sequenceIndex++;
        }
        
        \Log::info('Mission created from scans', [
            'mission_id' => $mission->id,
            'mission_name' => $missionName,
            'waypoint_count' => $scans->count(),
        ]);
        
        return $mission;
    }

    /**
     * Simulate auto scan movement (lawnmower pattern)
     */
    private function simulateAutoScan($session)
    {
        $boundary = json_decode($session->scan_boundary, true);
        if (!$boundary) {
            return;
        }
        
        $currentLat = (float)($session->latitude ?? $boundary['south']);
        $currentLng = (float)($session->longitude ?? $boundary['west']);
        $currentAlt = (float)($session->altitude ?? 30.0);
        
        // Initialize scan position if needed
        if ($currentLat == 0 || $currentLng == 0) {
            $user = auth()->user();
            $currentLat = $user->latitude ?? $boundary['south'];
            $currentLng = $user->longitude ?? $boundary['west'];
            $session->update([
                'latitude' => $currentLat,
                'longitude' => $currentLng,
                'altitude' => 30.0,
            ]);
        }
        
        // Lawnmower pattern parameters
        $rowSpacing = 0.0009; // ~100m between rows
        $speed = 3.0; // 3 m/s
        $updateInterval = 2; // 2 seconds per update
        $moveDistanceMeters = $speed * $updateInterval;
        
        // Calculate current row (based on latitude)
        $rowsFromSouth = floor(($currentLat - $boundary['south']) / $rowSpacing);
        $currentRowLat = $boundary['south'] + ($rowsFromSouth * $rowSpacing);
        
        // Determine direction: even rows go east, odd rows go west
        $goingEast = ($rowsFromSouth % 2 == 0);
        
        // Move along current row
        if ($goingEast) {
            // Moving east
            if ($currentLng < $boundary['east']) {
                $targetLng = min($boundary['east'], $currentLng + ($moveDistanceMeters / 111000 / cos(deg2rad($currentRowLat))));
                $newLat = $currentRowLat; // Stay on current row
                $newLng = $targetLng;
                $heading = 90; // East
            } else {
                // Reached east boundary, move to next row (north)
                $newRowLat = $currentRowLat + $rowSpacing;
                if ($newRowLat > $boundary['north']) {
                    // Finished scanning, return home
                    $user = auth()->user();
                    $homeLat = $user->latitude ?? -6.2088;
                    $homeLng = $user->longitude ?? 106.8456;
                    
                    $distanceToHome = $this->calculateDistance($currentLat, $currentLng, $homeLat, $homeLng);
                    if ($distanceToHome > 10) {
                        $bearing = $this->calculateBearing($currentLat, $currentLng, $homeLat, $homeLng);
                        $bearingRad = deg2rad($bearing);
                        $latDistanceDegrees = $moveDistanceMeters / 111000;
                        $cosLat = cos(deg2rad($currentLat));
                        if ($cosLat == 0 || abs($cosLat) < 0.01) {
                            $cosLat = 0.01;
                        }
                        $lonDistanceDegrees = $moveDistanceMeters / (111000 * abs($cosLat));
                        $newLat = $currentLat + ($latDistanceDegrees * cos($bearingRad));
                        $newLng = $currentLng + ($lonDistanceDegrees * sin($bearingRad));
                        $heading = $bearing;
                    } else {
                        $session->update(['status' => 'landing']);
                        return;
                    }
                } else {
                    $newLat = $newRowLat;
                    $newLng = $currentLng;
                    $heading = 0; // North
                }
            }
        } else {
            // Moving west
            if ($currentLng > $boundary['west']) {
                $targetLng = max($boundary['west'], $currentLng - ($moveDistanceMeters / 111000 / cos(deg2rad($currentRowLat))));
                $newLat = $currentRowLat; // Stay on current row
                $newLng = $targetLng;
                $heading = 270; // West
            } else {
                // Reached west boundary, move to next row (north)
                $newRowLat = $currentRowLat + $rowSpacing;
                if ($newRowLat > $boundary['north']) {
                    // Finished scanning, return home
                    $user = auth()->user();
                    $homeLat = $user->latitude ?? -6.2088;
                    $homeLng = $user->longitude ?? 106.8456;
                    
                    $distanceToHome = $this->calculateDistance($currentLat, $currentLng, $homeLat, $homeLng);
                    if ($distanceToHome > 10) {
                        $bearing = $this->calculateBearing($currentLat, $currentLng, $homeLat, $homeLng);
                        $bearingRad = deg2rad($bearing);
                        $latDistanceDegrees = $moveDistanceMeters / 111000;
                        $cosLat = cos(deg2rad($currentLat));
                        if ($cosLat == 0 || abs($cosLat) < 0.01) {
                            $cosLat = 0.01;
                        }
                        $lonDistanceDegrees = $moveDistanceMeters / (111000 * abs($cosLat));
                        $newLat = $currentLat + ($latDistanceDegrees * cos($bearingRad));
                        $newLng = $currentLng + ($lonDistanceDegrees * sin($bearingRad));
                        $heading = $bearing;
                    } else {
                        $session->update(['status' => 'landing']);
                        return;
                    }
                } else {
                    $newLat = $newRowLat;
                    $newLng = $currentLng;
                    $heading = 0; // North
                }
            }
        }
        
        // Validate and ensure minimum movement
        $newLat = max(-90, min(90, $newLat));
        $newLng = max(-180, min(180, $newLng));
        
        // CRITICAL: Ensure minimum movement to prevent stuck
        $minMove = 0.00001; // ~1.1 meters
        if (abs($newLat - $currentLat) < $minMove && abs($newLng - $currentLng) < $minMove) {
            if ($goingEast) {
                $newLng = $currentLng + $minMove;
            } else {
                $newLng = $currentLng - $minMove;
            }
        }
        
        // Update position
        $session->update([
            'latitude' => $newLat,
            'longitude' => $newLng,
            'altitude' => $currentAlt,
            'speed' => $speed,
            'heading' => $heading,
            'scan_progress' => ($session->scan_progress ?? 0) + 1,
        ]);
        
        // ML Detection: Try to detect using ML API
        // Only detect every 5 updates to avoid too many API calls (every ~10 seconds)
        $shouldDetect = (($session->scan_progress ?? 0) % 5 === 0);
        
        if ($shouldDetect) {
            try {
                $this->processMlDetection($session, $newLat, $newLng);
            } catch (\Exception $e) {
                Log::error('ML Detection error in auto scan', [
                    'error' => $e->getMessage(),
                    'session_id' => $session->session_id
                ]);
                // Fallback to simulation if ML API is not available
                if (rand(1, 100) <= 5) {
                    $this->createSimulatedScan($newLat, $newLng);
                }
            }
        }
        
        // Check if should return home (battery low or scan complete)
        if ((float)$session->battery_percentage < 20.0 || ($session->scan_progress ?? 0) > 200) {
            $user = auth()->user();
            $homeLat = $user->latitude ?? -6.2088;
            $homeLng = $user->longitude ?? 106.8456;
            
            $distanceToHome = $this->calculateDistance($newLat, $newLng, $homeLat, $homeLng);
            if ($distanceToHome > 10) {
                // Still returning
            } else {
                $session->update(['status' => 'landing']);
            }
        }
    }

    /**
     * Simulate mission execution
     */
    private function simulateMissionExecution($session)
    {
        if (!$session->mission_id) {
            return;
        }
        
        $mission = Mission::find($session->mission_id);
        if (!$mission || $mission->waypoints->isEmpty()) {
            return;
        }
        
        $waypoints = $mission->waypoints->sortBy('sequence');
        $currentWpIndex = $session->current_waypoint_index ?? 0;
        
        // Check if all waypoints completed
        if ($currentWpIndex >= $waypoints->count()) {
            // All waypoints completed, return to home
            $user = auth()->user();
            $homeLat = $user->latitude ?? -6.2088;
            $homeLng = $user->longitude ?? 106.8456;
            
            $currentLat = (float)($session->latitude ?? $homeLat);
            $currentLng = (float)($session->longitude ?? $homeLng);
            $distanceToHome = $this->calculateDistance($currentLat, $currentLng, $homeLat, $homeLng);
            
            if ($distanceToHome > 10) {
                // Still returning to home
                $speed = 3.0;
                $updateInterval = 2;
                $moveDistanceMeters = $speed * $updateInterval;
                
                $bearing = $this->calculateBearing($currentLat, $currentLng, $homeLat, $homeLng);
                $bearingRad = deg2rad($bearing);
                
                $latDistanceDegrees = $moveDistanceMeters / 111000;
                $cosLat = cos(deg2rad($currentLat));
                if ($cosLat == 0 || abs($cosLat) < 0.01) {
                    $cosLat = 0.01;
                }
                $lonDistanceDegrees = $moveDistanceMeters / (111000 * abs($cosLat));
                
                $newLat = $currentLat + ($latDistanceDegrees * cos($bearingRad));
                $newLng = $currentLng + ($lonDistanceDegrees * sin($bearingRad));
                
                // Validate coordinates
                $newLat = max(-90, min(90, $newLat));
                $newLng = max(-180, min(180, $newLng));
                
                // CRITICAL: Ensure minimum movement
                $minMove = 0.00001; // ~1.1 meters
                if (abs($newLat - $currentLat) < $minMove && abs($newLng - $currentLng) < $minMove) {
                    $newLat = $currentLat + ($minMove * cos($bearingRad));
                    $newLng = $currentLng + ($minMove * sin($bearingRad));
                }
                
                $session->update([
                    'latitude' => $newLat,
                    'longitude' => $newLng,
                    'speed' => $speed,
                    'heading' => $bearing,
                ]);
            } else {
                // Close to home, initiate landing
                $session->update(['status' => 'landing']);
            }
            return;
        }
        
        $currentWaypoint = $waypoints->values()[$currentWpIndex];
        $targetLat = (float)$currentWaypoint->latitude;
        $targetLng = (float)$currentWaypoint->longitude;
        $targetAlt = (float)$currentWaypoint->altitude;
        
        $currentLat = (float)($session->latitude ?? $targetLat);
        $currentLng = (float)($session->longitude ?? $targetLng);
        $currentAlt = (float)($session->altitude ?? $targetAlt);
        
        // Initialize position if invalid
        if ($currentLat == 0 || $currentLng == 0) {
            $user = auth()->user();
            $currentLat = $user->latitude ?? $targetLat;
            $currentLng = $user->longitude ?? $targetLng;
            $session->update([
                'latitude' => $currentLat,
                'longitude' => $currentLng,
                'altitude' => $targetAlt,
            ]);
        }
        
        // Calculate distance to waypoint
        $distance = $this->calculateDistance($currentLat, $currentLng, $targetLat, $targetLng);
        $altitudeDiff = abs($currentAlt - $targetAlt);
        
        // Check if reached waypoint (within 10m horizontal, 3m vertical)
        if ($distance < 10 && $altitudeDiff < 3) {
            // Reached waypoint
            $session->update([
                'latitude' => $targetLat,
                'longitude' => $targetLng,
                'altitude' => $targetAlt,
                'current_waypoint_index' => $currentWpIndex + 1,
            ]);
            
            // Execute waypoint action (spray)
            if ($currentWaypoint->action === 'spray') {
                // Simulate spray action (3 second delay)
                \Log::info('Spray action executed at waypoint', [
                    'waypoint_id' => $currentWaypoint->id,
                    'sequence' => $currentWaypoint->sequence,
                ]);
            }
            
            return;
        }
        
        // Move towards waypoint
        $waypointSpeed = (float)($currentWaypoint->speed ?? $mission->default_speed ?? 5.0);
        if ($waypointSpeed <= 0) {
            $waypointSpeed = 1.0; // Minimum speed
        }
        
        $updateInterval = 2; // 2 seconds per update
        $moveDistanceMeters = $waypointSpeed * $updateInterval;
        
        // Calculate bearing to waypoint
        $bearing = $this->calculateBearing($currentLat, $currentLng, $targetLat, $targetLng);
        $bearingRad = deg2rad($bearing);
        
        // Calculate movement in degrees
        $latDistanceDegrees = $moveDistanceMeters / 111000;
        $cosLat = cos(deg2rad($currentLat));
        if ($cosLat == 0 || abs($cosLat) < 0.01) {
            $cosLat = 0.01;
        }
        $lonDistanceDegrees = $moveDistanceMeters / (111000 * abs($cosLat));
        
        $newLat = $currentLat + ($latDistanceDegrees * cos($bearingRad));
        $newLng = $currentLng + ($lonDistanceDegrees * sin($bearingRad));
        
        // Validate coordinates
        $newLat = max(-90, min(90, $newLat));
        $newLng = max(-180, min(180, $newLng));
        
        // CRITICAL: Ensure minimum movement to prevent stuck
        $minMove = 0.00001; // ~1.1 meters
        if (abs($newLat - $currentLat) < $minMove && abs($newLng - $currentLng) < $minMove) {
            // Force minimum movement
            $newLat = $currentLat + ($minMove * cos($bearingRad));
            $newLng = $currentLng + ($minMove * sin($bearingRad));
        }
        
        // Adjust altitude gradually
        $altitudeChange = 2.0; // 2 meters per update
        if ($currentAlt < $targetAlt) {
            $newAlt = min($targetAlt, $currentAlt + $altitudeChange);
        } else {
            $newAlt = max($targetAlt, $currentAlt - $altitudeChange);
        }
        
        // Speed adjustment: increase when close to target
        $finalSpeed = $waypointSpeed;
        if ($distance < 20 && $distance > 10) {
            $finalSpeed = $waypointSpeed * 1.5; // Speed up when close
        }
        
        $session->update([
            'latitude' => $newLat,
            'longitude' => $newLng,
            'altitude' => $newAlt,
            'speed' => $finalSpeed,
            'heading' => $bearing,
        ]);
    }

    /**
     * Emergency stop
     */
    public function emergency(Request $request)
    {
        $session = DroneSession::where('user_id', auth()->id())
            ->whereIn('status', ['armed', 'taking_off', 'flying', 'landing'])
            ->latest()
            ->first();
        
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada session aktif'
            ], 400);
        }
        
        // Update mission status if exists
        if ($session->mission_id) {
            $mission = Mission::find($session->mission_id);
            if ($mission) {
                $mission->update(['status' => 'saved']);
            }
        }
        
        $session->update([
            'status' => 'emergency',
            'ended_at' => now(),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Emergency stop diaktifkan',
            'status' => 'emergency',
        ]);
    }

    /**
     * Get missions for dropdown
     */
    public function getMissions()
    {
        $missions = Mission::where('user_id', auth()->id())
            ->whereIn('status', ['saved', 'draft', 'active'])
            ->with('waypoints')
            ->has('waypoints')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json($missions->map(function ($mission) {
            return [
                'id' => $mission->id,
                'name' => $mission->name,
                'waypoint_count' => $mission->waypoints->count(),
            ];
        }));
    }

    /**
     * Calculate distance between two coordinates (Haversine formula)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meters
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return $earthRadius * $c;
    }

    /**
     * Calculate bearing between two coordinates
     */
    private function calculateBearing($lat1, $lon1, $lat2, $lon2)
    {
        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $dLon = deg2rad($lon2 - $lon1);
        
        $y = sin($dLon) * cos($lat2Rad);
        $x = cos($lat1Rad) * sin($lat2Rad) - sin($lat1Rad) * cos($lat2Rad) * cos($dLon);
        
        $bearing = atan2($y, $x);
        $bearing = rad2deg($bearing);
        $bearing = fmod($bearing + 360, 360);
        
        return $bearing;
    }

    /**
     * Create simulated scan
     * 
     * @param float $latitude
     * @param float $longitude
     */
    private function createSimulatedScan($latitude, $longitude)
    {
        // Generate unique scan_id
        $lastScan = Scan::where('user_id', auth()->id())
            ->where('scan_id', 'like', 'SCAN-%')
            ->orderByRaw('CAST(SUBSTRING(scan_id, 6) AS UNSIGNED) DESC')
            ->first();
        
        if ($lastScan && $lastScan->scan_id) {
            $lastNumber = (int)str_replace('SCAN-', '', $lastScan->scan_id);
            $scanIdNumber = $lastNumber + 1;
        } else {
            $scanIdNumber = 1;
        }
        
        $scanId = 'SCAN-' . str_pad($scanIdNumber, 6, '0', STR_PAD_LEFT);
        
        // Ensure scan_id is unique
        $attempts = 0;
        while (Scan::where('scan_id', $scanId)->exists() && $attempts < 100) {
            $scanIdNumber++;
            $scanId = 'SCAN-' . str_pad($scanIdNumber, 6, '0', STR_PAD_LEFT);
            $attempts++;
        }
        
        // Create scan record with simulated data
        Scan::create([
            'user_id' => auth()->id(),
            'scan_id' => $scanId,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'confidence' => rand(70, 95),
            'status' => 'detected',
            'scan_time' => now(),
            'notes' => 'Simulated detection from auto scan',
        ]);
    }

    /**
     * Process ML Detection during auto scan
     * 
     * @param DroneSession $session
     * @param float $latitude
     * @param float $longitude
     */
    private function processMlDetection($session, $latitude, $longitude)
    {
        $mlService = new MlDetectionService();
        
        // Check if ML API is available
        if (!$mlService->isAvailable()) {
            throw new \Exception('ML Detection API is not available');
        }

        // For now, we'll simulate image capture
        // In real implementation, this would capture image from drone camera
        $imagePath = $this->captureDroneImage($session, $latitude, $longitude);
        
        if (!$imagePath) {
            // If no image available, skip ML detection
            return;
        }

        try {
            // Call ML API for detection
            $detectionResult = $mlService->detectImage($imagePath, $latitude, $longitude);
            
            // Process detection results
            if (isset($detectionResult['summary']['count']) && $detectionResult['summary']['count'] > 0) {
                $this->saveMlDetection($detectionResult, $latitude, $longitude, $imagePath);
            }
        } catch (\Exception $e) {
            Log::error('ML Detection processing failed', [
                'error' => $e->getMessage(),
                'latitude' => $latitude,
                'longitude' => $longitude
            ]);
            throw $e;
        } finally {
            // Clean up temporary image if it was created
            if ($imagePath && strpos($imagePath, sys_get_temp_dir()) !== false) {
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
        }
    }

    /**
     * Capture image from drone (simulated for now)
     * In real implementation, this would interface with drone camera
     * 
     * @param DroneSession $session
     * @param float $latitude
     * @param float $longitude
     * @return string|null Image path
     */
    private function captureDroneImage($session, $latitude, $longitude)
    {
        // For simulation: Use a placeholder or test image
        // In real implementation, this would capture from drone camera
        
        // Try to use test images from Dataset/test_images if available
        $testImagesPath = base_path('Dataset/test_images');
        
        if (is_dir($testImagesPath)) {
            $testImages = glob($testImagesPath . '/*.{jpg,jpeg,png}', GLOB_BRACE);
            if (!empty($testImages)) {
                // Randomly select a test image for simulation
                $randomImage = $testImages[array_rand($testImages)];
                
                // Copy to temp directory for processing
                $tempPath = sys_get_temp_dir() . '/' . uniqid('drone_capture_') . '.jpg';
                copy($randomImage, $tempPath);
                
                return $tempPath;
            }
        }
        
        // If no test images available, return null (skip ML detection)
        return null;
    }

    /**
     * Save ML detection result to database
     * 
     * @param array $detectionResult Detection result from ML API
     * @param float $latitude
     * @param float $longitude
     * @param string|null $imagePath
     */
    private function saveMlDetection($detectionResult, $latitude, $longitude, $imagePath = null)
    {
        $mlService = new MlDetectionService();
        
        // Format detection data for Scan model
        $formattedData = $mlService->formatDetectionForScan($detectionResult);
        
        // Generate unique scan_id
        $lastScan = Scan::where('user_id', auth()->id())
            ->where('scan_id', 'like', 'SCAN-%')
            ->orderByRaw('CAST(SUBSTRING(scan_id, 6) AS UNSIGNED) DESC')
            ->first();
        
        if ($lastScan && $lastScan->scan_id) {
            $lastNumber = (int)str_replace('SCAN-', '', $lastScan->scan_id);
            $scanIdNumber = $lastNumber + 1;
        } else {
            $scanIdNumber = 1;
        }
        
        $scanId = 'SCAN-' . str_pad($scanIdNumber, 6, '0', STR_PAD_LEFT);
        
        // Ensure scan_id is unique
        $attempts = 0;
        while (Scan::where('scan_id', $scanId)->exists() && $attempts < 100) {
            $scanIdNumber++;
            $scanId = 'SCAN-' . str_pad($scanIdNumber, 6, '0', STR_PAD_LEFT);
            $attempts++;
        }

        // Save image if provided
        $savedImagePath = null;
        if ($imagePath && file_exists($imagePath)) {
            $savedImagePath = $this->saveDetectionImage($imagePath, $scanId);
        }

        // Create scan record with ML detection data
        $scan = Scan::create([
            'user_id' => auth()->id(),
            'scan_id' => $scanId,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'confidence' => $formattedData['confidence'],
            'detection_count' => $formattedData['detection_count'],
            'detection_type' => $formattedData['detection_type'],
            'detection_data' => $detectionResult['detections'] ?? [],
            'image_path' => $savedImagePath,
            'ml_model_version' => $formattedData['ml_model_version'],
            'status' => 'detected',
            'scan_time' => now(),
            'notes' => 'ML Detection from auto scan',
        ]);

        Log::info('ML Detection saved', [
            'scan_id' => $scanId,
            'detection_count' => $formattedData['detection_count'],
            'detection_type' => $formattedData['detection_type']
        ]);
    }

    /**
     * Save detection image to storage
     * 
     * @param string $imagePath Temporary image path
     * @param string $scanId Scan ID for naming
     * @return string Saved image path
     */
    private function saveDetectionImage($imagePath, $scanId)
    {
        try {
            $userId = auth()->id();
            $storagePath = "scans/{$userId}/{$scanId}.jpg";
            
            // Ensure directory exists
            Storage::disk('public')->makeDirectory("scans/{$userId}");
            
            // Copy image to storage
            Storage::disk('public')->put($storagePath, file_get_contents($imagePath));
            
            return $storagePath;
        } catch (\Exception $e) {
            Log::error('Failed to save detection image', [
                'error' => $e->getMessage(),
                'scan_id' => $scanId
            ]);
            return null;
        }
    }

    /**
     * Legacy methods (for compatibility)
     */
    public function takeoff(Request $request)
    {
        // This method is kept for compatibility but not used in new flow
        return response()->json([
            'success' => false,
            'message' => 'Gunakan Start Mission atau Auto Scan untuk take off otomatis'
        ], 400);
    }

    public function land(Request $request)
    {
        // This method is kept for compatibility but not used in new flow
        return response()->json([
            'success' => false,
            'message' => 'Landing otomatis dilakukan setelah mission atau auto scan selesai'
        ], 400);
    }
}

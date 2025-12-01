<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Scan;
use App\Models\Order;
use App\Models\DroneSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('farmer');
    }

    public function index()
    {
        $user = auth()->user();
        
        // Statistics
        $totalScans = Scan::where('user_id', $user->id)->count();
        $totalOrders = Order::where('user_id', $user->id)->count();
        $pendingOrders = Order::where('user_id', $user->id)->where('status', 'pending')->count();
        $completedOrders = Order::where('user_id', $user->id)->where('status', 'completed')->count();
        
        // Recent scans (latest 5)
        $recentScans = Scan::where('user_id', $user->id)
            ->orderBy('scan_time', 'desc')
            ->limit(5)
            ->get();
        
        // Recent orders (latest 5)
        $recentOrders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Scan statistics by confidence
        $highConfidenceScans = Scan::where('user_id', $user->id)
            ->where('confidence', '>=', 80)
            ->count();
        $mediumConfidenceScans = Scan::where('user_id', $user->id)
            ->whereBetween('confidence', [60, 79.99])
            ->count();
        $lowConfidenceScans = Scan::where('user_id', $user->id)
            ->where('confidence', '<', 60)
            ->count();
        
        // Garden information
        $gardenInfo = [
            'land_area' => $user->land_area,
            'garden_location' => $user->garden_location,
            'latitude' => $user->latitude,
            'longitude' => $user->longitude,
            'soil_type' => $user->soil_type,
            'planting_year' => $user->planting_year,
        ];
        
        // Drone status - check active DroneSession first
        $activeDroneSession = DroneSession::where('user_id', $user->id)
            ->whereIn('status', ['armed', 'taking_off', 'flying', 'landing', 'scanning'])
            ->orderBy('updated_at', 'desc')
            ->first();
        
        // Check if there are any scans
        $hasScans = Scan::where('user_id', $user->id)->exists();
        
        // Simple Online/Offline status
        $isOnline = $activeDroneSession !== null;
        
        $droneInfo = [
            'is_online' => $isOnline,
            'has_scans' => $hasScans,
        ];
        
        return view('farmer.dashboard', compact(
            'totalScans',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'recentScans',
            'recentOrders',
            'highConfidenceScans',
            'mediumConfidenceScans',
            'lowConfidenceScans',
            'gardenInfo',
            'droneInfo'
        ));
    }
}

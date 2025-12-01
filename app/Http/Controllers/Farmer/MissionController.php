<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\Waypoint;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MissionController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('farmer');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $missions = Mission::where('user_id', auth()->id())
            ->with('waypoints')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('farmer.missions.index', compact('missions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->user();
        return view('farmer.missions.create', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_altitude' => 'nullable|numeric|min:0|max:500',
            'default_speed' => 'nullable|numeric|min:0|max:20',
            'waypoints' => 'required|array|min:1',
            'waypoints.*.latitude' => 'required|numeric|between:-90,90',
            'waypoints.*.longitude' => 'required|numeric|between:-180,180',
            'waypoints.*.altitude' => 'nullable|numeric|min:0|max:500',
            'waypoints.*.speed' => 'nullable|numeric|min:0|max:20',
            'waypoints.*.action' => 'nullable|in:waypoint,scan,spray',
            'waypoints.*.delay_seconds' => 'nullable|integer|min:0',
        ]);

        $mission = Mission::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'description' => $request->description,
            'status' => 'saved',
            'default_altitude' => $request->default_altitude ?? 50.00,
            'default_speed' => $request->default_speed ?? 5.00,
        ]);

        foreach ($request->waypoints as $index => $wp) {
            Waypoint::create([
                'mission_id' => $mission->id,
                'sequence' => $index,
                'latitude' => $wp['latitude'],
                'longitude' => $wp['longitude'],
                'altitude' => $wp['altitude'] ?? $mission->default_altitude,
                'speed' => $wp['speed'] ?? $mission->default_speed,
                'action' => $wp['action'] ?? 'waypoint',
                'delay_seconds' => $wp['delay_seconds'] ?? 0,
                'notes' => $wp['notes'] ?? null,
            ]);
        }

        return redirect()->route('farmer.missions.index')
            ->with('success', 'Mission berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mission = Mission::where('user_id', auth()->id())
            ->with('waypoints')
            ->findOrFail($id);
        
        return view('farmer.missions.show', compact('mission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mission = Mission::where('user_id', auth()->id())
            ->with('waypoints')
            ->findOrFail($id);
        
        $user = auth()->user();
        
        return view('farmer.missions.edit', compact('mission', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mission = Mission::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_altitude' => 'nullable|numeric|min:0|max:500',
            'default_speed' => 'nullable|numeric|min:0|max:20',
            'waypoints' => 'required|array|min:1',
            'waypoints.*.latitude' => 'required|numeric|between:-90,90',
            'waypoints.*.longitude' => 'required|numeric|between:-180,180',
            'waypoints.*.altitude' => 'nullable|numeric|min:0|max:500',
            'waypoints.*.speed' => 'nullable|numeric|min:0|max:20',
            'waypoints.*.action' => 'nullable|in:waypoint,scan,spray',
            'waypoints.*.delay_seconds' => 'nullable|integer|min:0',
        ]);

        $mission->update([
            'name' => $request->name,
            'description' => $request->description,
            'default_altitude' => $request->default_altitude ?? 50.00,
            'default_speed' => $request->default_speed ?? 5.00,
        ]);

        // Delete existing waypoints
        $mission->waypoints()->delete();

        // Create new waypoints
        foreach ($request->waypoints as $index => $wp) {
            Waypoint::create([
                'mission_id' => $mission->id,
                'sequence' => $index,
                'latitude' => $wp['latitude'],
                'longitude' => $wp['longitude'],
                'altitude' => $wp['altitude'] ?? $mission->default_altitude,
                'speed' => $wp['speed'] ?? $mission->default_speed,
                'action' => $wp['action'] ?? 'waypoint',
                'delay_seconds' => $wp['delay_seconds'] ?? 0,
                'notes' => $wp['notes'] ?? null,
            ]);
        }

        return redirect()->route('farmer.missions.index')
            ->with('success', 'Mission berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mission = Mission::where('user_id', auth()->id())->findOrFail($id);
        $mission->delete();

        return redirect()->route('farmer.missions.index')
            ->with('success', 'Mission berhasil dihapus');
    }
}

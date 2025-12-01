<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GardenController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('farmer');
    }

    public function index()
    {
        $user = auth()->user();
        return view('farmer.garden', compact('user'));
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'land_area' => 'nullable|numeric|min:0',
            'garden_location' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'soil_type' => 'nullable|string|max:255',
            'planting_year' => 'nullable|integer|min:1900|max:' . date('Y'),
        ]);
        
        $user = auth()->user();
        $user->land_area = $request->land_area;
        $user->garden_location = $request->garden_location;
        $user->latitude = $request->latitude;
        $user->longitude = $request->longitude;
        $user->soil_type = $request->soil_type;
        $user->planting_year = $request->planting_year;
        $user->save();
        
        return back()->with('success', 'Data kebun berhasil diperbarui');
    }
}

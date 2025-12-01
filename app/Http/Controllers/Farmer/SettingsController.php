<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('farmer');
    }

    public function index()
    {
        return view('farmer.settings');
    }
    
    public function update(Request $request)
    {
        $user = auth()->user();
        
        // If only avatar is being uploaded (from separate form)
        if ($request->hasFile('avatar') && !$request->has('name')) {
            try {
                $request->validate([
                    'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                ]);
                
                // Delete old avatar if exists
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
                
                // Store new avatar
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $user->avatar = $avatarPath;
                $user->save();
                
                return back()->with('success', 'Foto profil berhasil diperbarui');
            } catch (\Illuminate\Validation\ValidationException $e) {
                return back()->withErrors($e->errors())->withInput();
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal mengunggah foto: ' . $e->getMessage());
            }
        }
        
        // Regular form update
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:20',
            'land_area' => 'nullable|numeric|min:0',
            'garden_location' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed',
        ]);
        
        // Update name, email, phone
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        
        // Update farmer-specific fields
        if ($request->filled('land_area')) {
            $user->land_area = $request->land_area;
        }
        if ($request->filled('garden_location')) {
            $user->garden_location = $request->garden_location;
        }
        
        // Update address fields
        if ($request->filled('address')) {
            $user->address = $request->address;
        }
        if ($request->filled('city')) {
            $user->city = $request->city;
        }
        if ($request->filled('postal_code')) {
            $user->postal_code = $request->postal_code;
        }
        
        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            try {
                // Delete old avatar if exists
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
                
                // Store new avatar
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $user->avatar = $avatarPath;
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal mengunggah foto: ' . $e->getMessage());
            }
        }
        
        // Update password if provided
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai']);
            }
            $user->password = Hash::make($request->password);
        }
        
        $user->save();
        
        return back()->with('success', 'Profil berhasil diperbarui');
    }
}

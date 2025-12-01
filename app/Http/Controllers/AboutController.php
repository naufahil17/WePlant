<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AboutController extends Controller
{
    public function index()
    {
        // If user is authenticated, redirect to their dashboard
        if (Auth::check()) {
            $user = Auth::user();
            
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'farmer':
                    return redirect()->route('farmer.dashboard');
                case 'partner':
                    return redirect()->route('partner.dashboard');
                default:
                    Auth::logout();
                    return redirect()->route('home');
            }
        }
        
        return view('pages.about');
    }
}



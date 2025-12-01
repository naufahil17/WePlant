<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class ShopController extends Controller
{
    public function index(Request $request)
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
        
        $query = Product::where('status', 'approved')->where('stock', '>', 0);
        
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $products = $query->latest()->paginate(12);
        $categories = Product::where('status', 'approved')->distinct()->pluck('category');
        
        return view('pages.shop', compact('products', 'categories'));
    }

    public function show($id)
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

        $product = Product::where('status', 'approved')->findOrFail($id);
        
        // Get related products (same category, exclude current product)
        $relatedProducts = Product::where('status', 'approved')
            ->where('stock', '>', 0)
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->latest()
            ->limit(4)
            ->get();
        
        return view('pages.product-detail', compact('product', 'relatedProducts'));
    }
}

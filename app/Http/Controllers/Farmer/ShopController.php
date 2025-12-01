<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('farmer');
    }

    public function index(Request $request)
    {
        $query = Product::where('status', 'approved')->where('stock', '>', 0);
        
        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        // Search by name
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $products = $query->latest()->paginate(12)->appends($request->query());
        $categories = Product::where('status', 'approved')
            ->where('stock', '>', 0)
            ->distinct()
            ->pluck('category')
            ->filter();
        
        return view('farmer.shop', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::where('status', 'approved')->findOrFail($id);
        
        // Get related products (same category, exclude current product)
        $relatedProducts = Product::where('status', 'approved')
            ->where('stock', '>', 0)
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->latest()
            ->limit(4)
            ->get();
        
        return view('farmer.product-detail', compact('product', 'relatedProducts'));
    }
}


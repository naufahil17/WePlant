<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('farmer');
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;
        $outOfStockItems = [];
        $lowStockItems = [];
        
        foreach ($cart as $id => $item) {
            $product = Product::where('status', 'approved')->find($id);
            if ($product) {
                // Check if product is out of stock
                if ($product->stock < 1) {
                    $outOfStockItems[] = $product->name;
                    // Remove from cart
                    unset($cart[$id]);
                    continue;
                }
                
                // Check if quantity exceeds stock
                if ($item['quantity'] > $product->stock) {
                    // Adjust quantity to available stock
                    $item['quantity'] = $product->stock;
                    $cart[$id]['quantity'] = $product->stock;
                }
                
                // Check if low stock
                if ($product->stock < $item['quantity']) {
                    $lowStockItems[] = [
                        'name' => $product->name,
                        'requested' => $item['quantity'],
                        'available' => $product->stock
                    ];
                }
                
                $cartItems[$id] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $product->price * $item['quantity'],
                ];
                $total += $cartItems[$id]['subtotal'];
            } else {
                // Product not found or not approved, remove from cart
                unset($cart[$id]);
            }
        }
        
        // Update cart session
        session()->put('cart', $cart);
        
        // Prepare messages
        $messages = [];
        if (!empty($outOfStockItems)) {
            $messages['out_of_stock'] = 'Produk berikut sudah habis stok dan telah dihapus dari keranjang: ' . implode(', ', $outOfStockItems);
        }
        if (!empty($lowStockItems)) {
            $lowStockMessages = [];
            foreach ($lowStockItems as $item) {
                $lowStockMessages[] = $item['name'] . ' (tersedia: ' . $item['available'] . ' unit, diminta: ' . $item['requested'] . ' unit)';
            }
            $messages['low_stock'] = 'Stok produk berikut tidak mencukupi: ' . implode(', ', $lowStockMessages);
        }
        
        return view('farmer.cart', compact('cartItems', 'total', 'messages'));
    }
    
    public function add(Request $request, $id)
    {
        $product = Product::where('status', 'approved')->findOrFail($id);
        
        if ($product->stock < 1) {
            return back()->with('error', 'Produk tidak tersedia');
        }
        
        // Get quantity from request, default to 1
        $quantity = (int) ($request->input('quantity', 1));
        
        // Validate quantity
        if ($quantity < 1) {
            return back()->with('error', 'Quantity minimal 1');
        }
        
        $cart = session()->get('cart', []);
        
        // Calculate total quantity if product already in cart
        $currentQuantity = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
        $totalQuantity = $currentQuantity + $quantity;
        
        // Check if total quantity exceeds stock
        if ($totalQuantity > $product->stock) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock . ' unit. Di keranjang: ' . $currentQuantity . ' unit');
        }
        
        // Add or update cart
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $totalQuantity;
        } else {
            $cart[$id] = [
                'quantity' => $quantity,
            ];
        }
        
        session()->put('cart', $cart);
        
        $message = $quantity > 1 
            ? $quantity . ' produk ditambahkan ke keranjang' 
            : 'Produk ditambahkan ke keranjang';
        
        return back()->with('success', $message);
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::where('status', 'approved')->findOrFail($id);
        $cart = session()->get('cart', []);
        
        if (!isset($cart[$id])) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Produk tidak ditemukan di keranjang'], 404);
            }
            return back()->with('error', 'Produk tidak ditemukan di keranjang');
        }

        $quantity = (int) $request->quantity;
        
        // Validate quantity
        if ($quantity < 1) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Quantity minimal 1'], 400);
            }
            return back()->with('error', 'Quantity minimal 1');
        }
        
        if ($quantity > $product->stock) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock], 400);
            }
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock);
        }
        
        // Update quantity
        $cart[$id]['quantity'] = $quantity;
        session()->put('cart', $cart);
        
        // Calculate updated totals
        $cartItems = [];
        $total = 0;
        foreach ($cart as $cartId => $cartItem) {
            $cartProduct = Product::where('status', 'approved')->find($cartId);
            if ($cartProduct) {
                $subtotal = $cartProduct->price * $cartItem['quantity'];
                $cartItems[$cartId] = [
                    'product' => $cartProduct,
                    'quantity' => $cartItem['quantity'],
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }
        }
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Keranjang diperbarui',
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
                'total' => $total,
                'formatted_subtotal' => 'Rp ' . number_format($product->price * $quantity, 0, ',', '.'),
                'formatted_total' => 'Rp ' . number_format($total, 0, ',', '.')
            ]);
        }
        
        return back()->with('success', 'Keranjang diperbarui');
    }
    
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        
        return back()->with('success', 'Produk dihapus dari keranjang');
    }
    
    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Keranjang dikosongkan');
    }
}


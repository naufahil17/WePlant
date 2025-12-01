<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\BankAccount;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }
        
        $cartItems = [];
        $total = 0;
        $outOfStockItems = [];
        $hasIssues = false;
        
        foreach ($cart as $id => $item) {
            $product = Product::with('partner')->where('status', 'approved')->find($id);
            if ($product) {
                // Check if product is out of stock
                if ($product->stock < 1) {
                    $outOfStockItems[] = $product->name;
                    unset($cart[$id]);
                    $hasIssues = true;
                    continue;
                }
                
                // Check if quantity exceeds stock
                if ($item['quantity'] > $product->stock) {
                    $cart[$id]['quantity'] = $product->stock;
                    $item['quantity'] = $product->stock;
                    $hasIssues = true;
                }
                
                $cartItems[$id] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $product->price * $item['quantity'],
                ];
                $total += $cartItems[$id]['subtotal'];
            } else {
                unset($cart[$id]);
                $hasIssues = true;
            }
        }
        
        // Update cart session
        session()->put('cart', $cart);
        
        // If there are issues, redirect back to cart with message
        if ($hasIssues) {
            $message = '';
            if (!empty($outOfStockItems)) {
                $message = 'Beberapa produk sudah habis stok: ' . implode(', ', $outOfStockItems) . '. Silakan periksa keranjang Anda.';
            } else {
                $message = 'Stok beberapa produk telah berubah. Silakan periksa keranjang Anda.';
            }
            return redirect()->route('cart')->with('error', $message);
        }
        
        // Get bank accounts from admin
        // Since bank accounts are now managed by admin, get all active bank accounts
        // Get all active bank accounts (no user_id filter since all are managed by admin)
        $bankAccounts = BankAccount::bankTransfer()
            ->orderBy('name')
            ->get();
        
        // Get virtual accounts from admin
        $virtualAccounts = BankAccount::virtualAccount()
            ->orderBy('name')
            ->get();
        
        return view('pages.checkout', compact('cartItems', 'total', 'bankAccounts', 'virtualAccounts'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'payment_method' => 'required|in:transfer,bank,cod',
            'selected_bank' => 'required_if:payment_method,transfer|required_if:payment_method,bank',
        ]);
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }
        
        // Validate stock before checkout
        $outOfStockItems = [];
        $insufficientStockItems = [];
        
        foreach ($cart as $id => $item) {
            $product = Product::where('status', 'approved')->find($id);
            if (!$product) {
                unset($cart[$id]);
                continue;
            }
            
            if ($product->stock < 1) {
                $outOfStockItems[] = $product->name;
                unset($cart[$id]);
            } elseif ($item['quantity'] > $product->stock) {
                $insufficientStockItems[] = [
                    'name' => $product->name,
                    'requested' => $item['quantity'],
                    'available' => $product->stock
                ];
            }
        }
        
        // Update cart if there are issues
        if (!empty($outOfStockItems) || !empty($insufficientStockItems)) {
            session()->put('cart', $cart);
            $message = '';
            if (!empty($outOfStockItems)) {
                $message = 'Produk berikut sudah habis stok: ' . implode(', ', $outOfStockItems) . '. ';
            }
            if (!empty($insufficientStockItems)) {
                $items = [];
                foreach ($insufficientStockItems as $item) {
                    $items[] = $item['name'] . ' (tersedia: ' . $item['available'] . ' unit)';
                }
                $message .= 'Stok produk berikut tidak mencukupi: ' . implode(', ', $items);
            }
            return redirect()->route('cart')->with('error', $message . ' Silakan periksa keranjang Anda.');
        }
        
        // Calculate total
        $total = 0;
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $total += $product->price * $item['quantity'];
            }
        }
        
        // Create order
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'payment_method' => $request->payment_method,
            'selected_bank' => in_array($request->payment_method, ['transfer', 'bank']) ? $request->selected_bank : null,
            'status' => 'pending',
            'total' => $total,
        ]);
        
        // Create order items
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $item['quantity'],
                ]);
                
                // Update product stock
                $product->stock -= $item['quantity'];
                $product->save();
            }
        }
        
        session()->forget('cart');
        
        // If payment method is transfer or virtual account, redirect to payment detail page
        if (in_array($request->payment_method, ['transfer', 'bank'])) {
            return redirect()->route('payment.detail', $order->id);
        }
        
        // For COD, redirect to shop with success message
        return redirect()->route('shop')->with('success', 'Pesanan berhasil dibuat! Nomor pesanan: ' . $order->order_number);
    }
    
    public function paymentDetail($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        
        // Verify that order belongs to authenticated user
        if (auth()->check() && $order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }
        
        // Get bank account information from admin
        $bankAccount = null;
        if ($order->selected_bank) {
            if ($order->payment_method === 'transfer') {
                $bankAccount = BankAccount::where('code', $order->selected_bank)
                    ->where('type', 'bank_transfer')
                    ->where('is_active', true)
                    ->first();
            } elseif ($order->payment_method === 'bank') {
                $bankAccount = BankAccount::where('code', $order->selected_bank)
                    ->where('type', 'virtual_account')
                    ->where('is_active', true)
                    ->first();
            }
        }
        
        return view('pages.payment-detail', compact('order', 'bankAccount'));
    }
    
    public function confirmPayment($id)
    {
        $order = Order::findOrFail($id);
        
        // Verify that order belongs to authenticated user
        if (auth()->check() && $order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }
        
        // Only allow confirmation for pending orders
        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan ini sudah diproses atau tidak dapat dikonfirmasi');
        }
        
        // Update order status to payment_confirmed (menunggu diproses oleh mitra)
        $order->status = 'payment_confirmed';
        $order->save();
        
        // Return JSON response if request is AJAX
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dikonfirmasi! Pesanan Anda menunggu diproses oleh mitra.'
            ]);
        }
        
        return back()->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan Anda menunggu diproses oleh mitra.');
    }
}


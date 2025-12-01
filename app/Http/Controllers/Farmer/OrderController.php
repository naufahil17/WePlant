<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('farmer');
    }

    public function index(Request $request)
    {
        $query = Order::where('user_id', auth()->id())
            ->with('items')
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        // Map status to Indonesian
        $statusMap = [
            'pending' => 'Menunggu Konfirmasi',
            'payment_confirmed' => 'Pembayaran Dikonfirmasi',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        $selectedStatus = $request->get('status', 'all');

        return view('farmer.orders', compact('orders', 'statusMap', 'selectedStatus'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->findOrFail($id);

        $statusMap = [
            'pending' => 'Menunggu Konfirmasi',
            'payment_confirmed' => 'Pembayaran Dikonfirmasi',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        $paymentMethodMap = [
            'transfer' => 'Transfer Bank',
            'bank' => 'Bank',
            'cod' => 'Cash on Delivery (COD)',
        ];

        return response()->json([
            'order_number' => $order->order_number,
            'order_id' => $order->id,
            'status' => $order->status,
            'status_text' => $statusMap[$order->status] ?? $order->status,
            'status_color' => $this->getStatusColor($order->status),
            'created_at' => $order->created_at->format('d M Y'),
            'created_at_time' => $order->created_at->format('H:i'),
            'updated_at' => $order->updated_at->format('d M Y H:i'),
            'name' => $order->name,
            'email' => $order->email,
            'phone' => $order->phone,
            'address' => $order->address,
            'city' => $order->city,
            'postal_code' => $order->postal_code,
            'payment_method' => $order->payment_method,
            'payment_method_text' => $paymentMethodMap[$order->payment_method] ?? $order->payment_method,
            'selected_bank' => $order->selected_bank,
            'total' => number_format($order->total, 0, ',', '.'),
            'items' => $order->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name ?? 'Produk tidak ditemukan',
                    'product_image' => $item->product->image ?? 'https://via.placeholder.com/100',
                    'product_category' => $item->product->category ?? '-',
                    'quantity' => $item->quantity,
                    'price' => number_format($item->price, 0, ',', '.'),
                    'subtotal' => number_format($item->subtotal, 0, ',', '.'),
                ];
            }),
        ]);
    }

    private function getStatusColor($status)
    {
        return match($status) {
            'pending' => 'bg-gray-100 text-gray-800',
            'payment_confirmed' => 'bg-blue-100 text-blue-800',
            'processing' => 'bg-purple-100 text-purple-800',
            'shipped' => 'bg-indigo-100 text-indigo-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function cancel($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->findOrFail($id);
        
        // Only allow cancel for orders that are pending
        if ($order->status !== 'pending') {
            return back()->with('error', 'Hanya pesanan yang masih menunggu yang dapat dibatalkan');
        }
        
        // Cancel the order
        $order->status = 'cancelled';
        $order->save();
        
        // Restore stock for all items
        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->stock += $item->quantity;
                $item->product->save();
            }
        }
        
        return back()->with('success', 'Pesanan berhasil dibatalkan');
    }

    public function destroy($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->findOrFail($id);
        
        // Only allow delete for completed or cancelled orders
        if (!in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Hanya pesanan yang sudah selesai atau dibatalkan yang dapat dihapus');
        }
        
        // Delete the order
        $order->delete();
        
        return back()->with('success', 'Pesanan berhasil dihapus');
    }
}

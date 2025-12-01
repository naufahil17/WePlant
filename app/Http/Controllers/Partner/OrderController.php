<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        
        // Get orders that contain products from this partner
        $query = Order::whereHas('items.product', function($q) {
            $q->where('partner_id', auth()->id());
        })->with(['items.product', 'user']);
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->query());
        
        // Calculate stats
        $allOrders = Order::whereHas('items.product', function($q) {
            $q->where('partner_id', auth()->id());
        });
        
        $stats = [
            'total' => (clone $allOrders)->count(),
            'pending' => (clone $allOrders)->where('status', 'pending')->count(),
            'payment_confirmed' => (clone $allOrders)->where('status', 'payment_confirmed')->count(),
            'processing' => (clone $allOrders)->where('status', 'processing')->count(),
            'shipped' => (clone $allOrders)->where('status', 'shipped')->count(),
            'completed' => (clone $allOrders)->where('status', 'completed')->count(),
            'cancelled' => (clone $allOrders)->where('status', 'cancelled')->count(),
        ];
        
        return view('partner.orders', compact('orders', 'stats', 'status'));
    }
    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,payment_confirmed,processing,shipped,completed,cancelled',
        ]);
        
        $order = Order::whereHas('items.product', function($q) {
            $q->where('partner_id', auth()->id());
        })->findOrFail($id);
        
        // Validate status transitions - strict rules
        // Partner can confirm pending orders or process payment_confirmed orders
        if ($request->status === 'payment_confirmed') {
            // Partner can confirm pending orders
            if ($order->status !== 'pending') {
                return back()->with('error', 'Hanya pesanan dengan status menunggu yang dapat dikonfirmasi. Status saat ini: ' . $this->getStatusText($order->status));
            }
        }
        
        if ($request->status === 'processing') {
            // Partner can process orders that are payment_confirmed
            if ($order->status !== 'payment_confirmed') {
                return back()->with('error', 'Pesanan harus dikonfirmasi terlebih dahulu sebelum dapat diproses. Status saat ini: ' . $this->getStatusText($order->status));
            }
        }
        
        // Validate other transitions
        if ($request->status === 'shipped') {
            if ($order->status !== 'processing') {
                return back()->with('error', 'Hanya pesanan yang sedang diproses yang dapat dikirim');
            }
        }
        
        if ($request->status === 'completed') {
            if ($order->status !== 'shipped') {
                return back()->with('error', 'Hanya pesanan yang sudah dikirim yang dapat diselesaikan');
            }
        }
        
        // Prevent invalid status changes
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah statusnya');
        }
        
        // Prevent changing to pending (this is initial status)
        if ($request->status === 'pending') {
            return back()->with('error', 'Tidak dapat mengubah status kembali ke menunggu konfirmasi');
        }
        
        $order->status = $request->status;
        $order->save();
        
        $statusText = [
            'pending' => 'Menunggu Konfirmasi',
            'payment_confirmed' => 'Pembayaran Dikonfirmasi',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        
        return back()->with('success', 'Status pesanan berhasil diubah menjadi ' . $statusText[$request->status]);
    }
    
    private function getStatusText($status)
    {
        $statusMap = [
            'pending' => 'Menunggu Konfirmasi',
            'payment_confirmed' => 'Pembayaran Dikonfirmasi',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        
        return $statusMap[$status] ?? $status;
    }
    
    public function show($id)
    {
        $order = Order::whereHas('items.product', function($q) {
            $q->where('partner_id', auth()->id());
        })->with(['items.product', 'user'])->findOrFail($id);
        
        return view('partner.order-detail', compact('order'));
    }
    
    public function cancel($id)
    {
        $order = Order::whereHas('items.product', function($q) {
            $q->where('partner_id', auth()->id());
        })->findOrFail($id);
        
        // Only allow cancel for orders that are not completed or cancelled
        // Partner can cancel until shipped status
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat dibatalkan lagi');
        }
        
        // Partner can only process orders that are payment_confirmed
        // They cannot process pending orders (waiting for payment confirmation)
        
        // Get all items in the order
        $allItems = $order->items;
        
        // Get only items from this partner's products
        $partnerItems = $allItems->filter(function($item) {
            return $item->product && $item->product->partner_id === auth()->id();
        });
        
        // Check if all items belong to this partner
        $allItemsBelongToPartner = $allItems->count() === $partnerItems->count();
        
        if ($allItemsBelongToPartner) {
            // If all items belong to this partner, cancel the entire order
            $order->status = 'cancelled';
            $order->save();
            
            // Restore stock for all items
            foreach ($partnerItems as $item) {
                if ($item->product) {
                    $item->product->stock += $item->quantity;
                    $item->product->save();
                }
            }
            
            return back()->with('success', 'Pesanan berhasil dibatalkan');
        } else {
            // If order has items from other partners, only cancel this partner's items
            foreach ($partnerItems as $item) {
                // Restore stock
                if ($item->product) {
                    $item->product->stock += $item->quantity;
                    $item->product->save();
                }
                $item->delete();
            }
            
            // Recalculate order total
            $order->total = $order->items()->sum('subtotal');
            $order->save();
            
            return back()->with('success', 'Item pesanan Anda berhasil dibatalkan dari pesanan');
        }
    }
    
    public function destroy($id)
    {
        // Find order that contains products from this partner
        $order = Order::whereHas('items.product', function($q) {
            $q->where('partner_id', auth()->id());
        })->with('items.product')->findOrFail($id);
        
        // Only allow delete for completed or cancelled orders
        if (!in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Hanya pesanan yang sudah selesai atau dibatalkan yang dapat dihapus');
        }
        
        // Get all items in the order
        $allItems = $order->items;
        
        // Get only items from this partner's products
        $partnerItems = $allItems->filter(function($item) {
            return $item->product && $item->product->partner_id === auth()->id();
        });
        
        // Check if all items belong to this partner
        $allItemsBelongToPartner = $allItems->count() === $partnerItems->count();
        
        if ($allItemsBelongToPartner) {
            // If all items belong to this partner, delete the entire order
            $order->delete();
            return back()->with('success', 'Pesanan berhasil dihapus');
        } else {
            // If order has items from other partners, only delete this partner's items
            foreach ($partnerItems as $item) {
                $item->delete();
            }
            
            // Recalculate order total
            $order->total = $order->items()->sum('subtotal');
            $order->save();
            
            return back()->with('success', 'Item pesanan Anda berhasil dihapus dari pesanan');
        }
    }
}

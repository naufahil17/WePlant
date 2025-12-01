<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('partner');
    }

    public function index()
    {
        $partnerId = auth()->id();
        
        // Product statistics
        $stats = [
            'total_products' => Product::where('partner_id', $partnerId)->count(),
            'approved_products' => Product::where('partner_id', $partnerId)->where('status', 'approved')->count(),
            'pending_products' => Product::where('partner_id', $partnerId)->where('status', 'pending')->count(),
        ];
        
        // Recent orders (last 5 orders)
        $recentOrders = Order::whereHas('items.product', function($q) use ($partnerId) {
            $q->where('partner_id', $partnerId);
        })
        ->with(['items.product', 'user'])
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
        
        // Best selling products (top 5)
        $bestSellingProducts = OrderItem::whereHas('product', function($q) use ($partnerId) {
            $q->where('partner_id', $partnerId);
        })
        ->whereHas('order', function($q) {
            $q->where('status', 'completed');
        })
        ->select('product_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
        ->with('product')
        ->groupBy('product_id')
        ->orderBy('total_sold', 'desc')
        ->limit(5)
        ->get();
        
        // Total revenue (from completed orders)
        $totalRevenue = OrderItem::whereHas('product', function($q) use ($partnerId) {
            $q->where('partner_id', $partnerId);
        })
        ->whereHas('order', function($q) {
            $q->where('status', 'completed');
        })
        ->sum('subtotal');
        
        // Monthly sales data (last 6 months)
        $monthlySales = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();
            
            $sales = OrderItem::whereHas('product', function($q) use ($partnerId) {
                $q->where('partner_id', $partnerId);
            })
            ->whereHas('order', function($q) use ($monthStart, $monthEnd) {
                $q->where('status', 'completed')
                  ->whereBetween('created_at', [$monthStart, $monthEnd]);
            })
            ->sum('subtotal');
            
            $monthlySales[] = [
                'month' => $date->format('M'),
                'sales' => $sales
            ];
        }
        
        // Calculate max sales for chart scaling
        $salesValues = array_column($monthlySales, 'sales');
        if (!empty($salesValues)) {
            $maxSales = max($salesValues);
            if ($maxSales <= 0) {
                $maxSales = 1;
            }
        } else {
            $maxSales = 1;
        }
        
        // Ensure monthlySales is always an array with 6 months
        if (count($monthlySales) < 6) {
            // Fill missing months if needed
            $filledMonthlySales = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $monthKey = $date->format('M');
                
                // Find existing data for this month
                $found = false;
                foreach ($monthlySales as $month) {
                    if ($month['month'] === $monthKey) {
                        $filledMonthlySales[] = $month;
                        $found = true;
                        break;
                    }
                }
                
                if (!$found) {
                    $filledMonthlySales[] = [
                        'month' => $monthKey,
                        'sales' => 0
                    ];
                }
            }
            $monthlySales = $filledMonthlySales;
        }
        
        // Stock notifications
        $outOfStockProducts = Product::where('partner_id', $partnerId)
            ->where('status', 'approved')
            ->where('stock', '<=', 0)
            ->get();
        
        $lowStockProducts = Product::where('partner_id', $partnerId)
            ->where('status', 'approved')
            ->where('stock', '>', 0)
            ->where('stock', '<=', 10)
            ->get();
        
        // New orders that need attention (payment_confirmed - ready to process)
        $newOrdersCount = Order::whereHas('items.product', function($q) use ($partnerId) {
            $q->where('partner_id', $partnerId);
        })
        ->where('status', 'payment_confirmed')
        ->count();
        
        return view('partner.dashboard', compact(
            'stats', 
            'recentOrders', 
            'bestSellingProducts', 
            'totalRevenue',
            'monthlySales',
            'maxSales',
            'outOfStockProducts',
            'lowStockProducts',
            'newOrdersCount'
        ));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('admin');
    }

    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_farmers' => User::where('role', 'farmer')->count(),
            'total_partners' => User::where('role', 'partner')->count(),
            'total_products' => Product::count(),
            'pending_products' => Product::where('status', 'pending')->count(),
        ];
        
        // Monthly sales data (last 6 months)
        $monthlySales = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();
            
            $sales = Order::where('status', 'completed')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('total');
            
            $monthlySales[] = [
                'month' => $date->format('M'),
                'sales' => $sales
            ];
        }
        
        // Farmer registration data (last 6 months)
        $farmerRegistrations = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();
            
            $count = User::where('role', 'farmer')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();
            
            $farmerRegistrations[] = [
                'month' => $date->format('M'),
                'count' => $count
            ];
        }
        
        // Partner registration data (last 6 months)
        $partnerRegistrations = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();
            
            $count = User::where('role', 'partner')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();
            
            $partnerRegistrations[] = [
                'month' => $date->format('M'),
                'count' => $count
            ];
        }
        
        return view('admin.dashboard', compact('stats', 'monthlySales', 'farmerRegistrations', 'partnerRegistrations'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller
{
    public function index()
    {
        // Farmer tetap bisa akses tracking (tidak di-redirect)
        // Tapi halaman akan menampilkan tombol kembali ke dashboard
        
        return view('pages.tracking');
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
        ]);

        $order = Order::where('order_number', $request->order_number)->first();

        if (!$order) {
            return back()->with('error', 'Nomor pesanan tidak ditemukan. Pastikan nomor pesanan yang Anda masukkan benar.');
        }

        return view('pages.tracking-result', compact('order'));
    }
}

<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Scan;
use Illuminate\Http\Request;

class ScanHistoryController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('farmer');
    }

    public function index()
    {
        $scans = Scan::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('farmer.scan-history', compact('scans'));
    }
}


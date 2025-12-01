<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Scan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class DroneController extends Controller
{
    public function index()
    {
        // Get all scans for the authenticated farmer
        $scans = Scan::where('user_id', auth()->id())
            ->orderBy('scan_time', 'desc')
            ->get();
        
        $totalScans = $scans->count();
        
        return view('farmer.drone', compact('scans', 'totalScans'));
    }
    
    public function exportPdf()
    {
        $scans = Scan::where('user_id', auth()->id())
            ->orderBy('scan_time', 'desc')
            ->get();
        
        $data = [
            'scans' => $scans,
            'farmerName' => auth()->user()->name,
            'generatedAt' => Carbon::now()->format('d F Y H:i:s'),
            'totalScans' => $scans->count(),
        ];
        
        $pdf = Pdf::loadView('farmer.scans-pdf', $data);
        return $pdf->download('data-scan-' . Carbon::now()->format('Y-m-d') . '.pdf');
    }
    
    public function exportExcel()
    {
        $scans = Scan::where('user_id', auth()->id())
            ->orderBy('scan_time', 'desc')
            ->get();
        
        // Create CSV data
        $data = [
            ['DATA SCAN WEPLAN(T)', '', '', '', ''],
            ['Petani', auth()->user()->name, '', '', ''],
            ['Dibuat pada', Carbon::now()->format('d F Y H:i:s'), '', '', ''],
            ['', '', '', '', ''],
            ['ID Scan', 'Waktu Scan', 'Latitude', 'Longitude', 'Confidence (%)'],
        ];
        
        foreach ($scans as $scan) {
            $data[] = [
                $scan->scan_id,
                $scan->scan_time->format('d/m/Y H:i:s'),
                $scan->latitude ? number_format($scan->latitude, 8) : '-',
                $scan->longitude ? number_format($scan->longitude, 8) : '-',
                number_format($scan->confidence, 2),
            ];
        }
        
        $filename = 'data-scan-' . Carbon::now()->format('Y-m-d') . '.csv';
        
        // Create CSV content
        $csvContent = "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
        foreach ($data as $row) {
            $csvContent .= implode(',', array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, $row)) . "\n";
        }
        
        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
    
    public function destroy($id)
    {
        $scan = Scan::where('user_id', auth()->id())
            ->findOrFail($id);
        
        $scan->delete();
        
        return back()->with('success', 'Data scan berhasil dihapus');
    }
    
    public function destroyAll()
    {
        $deletedCount = Scan::where('user_id', auth()->id())->delete();
        
        return back()->with('success', "Semua data scan ({$deletedCount} data) berhasil dihapus");
    }
}

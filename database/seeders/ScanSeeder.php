<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Scan;
use App\Models\User;
use Carbon\Carbon;

class ScanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all farmers
        $farmers = User::where('role', 'farmer')->get();
        
        if ($farmers->isEmpty()) {
            $this->command->warn('Tidak ada user dengan role farmer. Silakan jalankan UserSeeder terlebih dahulu.');
            return;
        }
        
        // Koordinat area kebun (contoh untuk Sumatera)
        $locations = [
            ['lat' => -0.789275, 'lng' => 101.343506], // Riau
            ['lat' => -0.263280, 'lng' => 101.569397], // Pekanbaru
            ['lat' => -0.508744, 'lng' => 101.447777], // Kampar
            ['lat' => -0.316667, 'lng' => 101.750000], // Pelalawan
            ['lat' => -0.416667, 'lng' => 101.583333], // Siak
            ['lat' => -0.500000, 'lng' => 101.666667], // Rokan Hulu
        ];
        
        $statuses = ['pending', 'completed', 'processing'];
        $scanCount = 0;
        
        foreach ($farmers as $farmer) {
            // Generate 15-20 scans per farmer
            $numberOfScans = rand(15, 20);
            
            for ($i = 0; $i < $numberOfScans; $i++) {
                // Random time within last 30 days
                $daysAgo = rand(0, 30);
                $hoursAgo = rand(0, 23);
                $minutesAgo = rand(0, 59);
                $scanTime = Carbon::now()->subDays($daysAgo)->subHours($hoursAgo)->subMinutes($minutesAgo);
                
                // Random location
                $location = $locations[array_rand($locations)];
                
                // Random confidence (50-98%)
                $confidence = rand(50, 98) + (rand(0, 99) / 100);
                
                // Generate unique scan ID
                $scanId = 'SCAN-' . strtoupper(substr(md5($farmer->id . $i . time()), 0, 8)) . '-' . $scanTime->format('Ymd');
                
                Scan::create([
                    'user_id' => $farmer->id,
                    'scan_id' => $scanId,
                    'scan_time' => $scanTime,
                    'latitude' => $location['lat'] + (rand(-100, 100) / 10000), // Add small variation
                    'longitude' => $location['lng'] + (rand(-100, 100) / 10000), // Add small variation
                    'confidence' => $confidence,
                    'status' => $statuses[array_rand($statuses)],
                    'notes' => rand(0, 1) ? 'Scan otomatis dari drone' : null,
                ]);
                
                $scanCount++;
            }
        }
        
        $this->command->info("Berhasil membuat {$scanCount} data scan dummy untuk {$farmers->count()} petani!");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DroneSession extends Model
{
    protected $fillable = [
        'user_id',
        'mission_id',
        'session_id',
        'status',
        'latitude',
        'longitude',
        'altitude',
        'speed',
        'heading',
        'battery_percentage',
        'signal_strength',
        'current_waypoint_index',
        'started_at',
        'ended_at',
        'scan_mode',
        'scan_boundary',
        'scan_progress',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'altitude' => 'decimal:2',
        'speed' => 'decimal:2',
        'heading' => 'decimal:2',
        'battery_percentage' => 'integer',
        'signal_strength' => 'integer',
        'current_waypoint_index' => 'integer',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }
}

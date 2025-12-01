<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    protected $fillable = [
        'user_id',
        'scan_id',
        'scan_time',
        'latitude',
        'longitude',
        'confidence',
        'status',
        'notes',
        'detection_count',
        'detection_type',
        'detection_data',
        'image_path',
        'ml_model_version',
    ];

    protected $casts = [
        'scan_time' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'confidence' => 'decimal:2',
        'detection_count' => 'integer',
        'detection_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

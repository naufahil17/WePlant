<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mission extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'status',
        'default_altitude',
        'default_speed',
    ];

    protected $casts = [
        'default_altitude' => 'decimal:2',
        'default_speed' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function waypoints(): HasMany
    {
        return $this->hasMany(Waypoint::class)->orderBy('sequence');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(DroneSession::class);
    }
}

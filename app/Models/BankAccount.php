<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'name',
        'code',
        'account_number',
        'account_name',
        'type',
        'color',
        'is_active',
        'user_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Scope untuk bank transfer
    public function scopeBankTransfer($query)
    {
        return $query->where('type', 'bank_transfer')->where('is_active', true);
    }

    // Scope untuk virtual account
    public function scopeVirtualAccount($query)
    {
        return $query->where('type', 'virtual_account')->where('is_active', true);
    }

    // Relasi ke user (partner)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Court extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
        'off_peak_rate',
        'peak_rate',
        'is_active',
    ];

    protected $casts = [
        'off_peak_rate' => 'float',
        'peak_rate' => 'float',
        'is_active' => 'boolean',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function slotLocks(): HasMany
    {
        return $this->hasMany(SlotLock::class);
    }
}

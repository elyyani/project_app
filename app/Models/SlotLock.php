<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlotLock extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'court_id',
        'booking_date',
        'slot_hour',
        'locked_by',
        'expires_at',
        'created_at',
    ];

    protected $casts = [
        'court_id' => 'integer',
        'slot_hour' => 'integer',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'booking_id',
        'transaction_ref',
        'payment_type',
        'amount',
        'payment_method',
        'paid_at',
    ];

    protected $casts = [
        'booking_id' => 'integer',
        'amount' => 'float',
        'paid_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}

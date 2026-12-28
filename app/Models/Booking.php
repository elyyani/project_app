<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'customer_id',
        'court_id',
        'customer_name',
        'phone_number',
        'booking_date',
        'slot_hour',
        'total_price',
        'paid_amount',
        'status',
    ];

    protected $casts = [
        'customer_id' => 'integer',
        'court_id' => 'integer',
        'slot_hour' => 'integer',
        'total_price' => 'float',
        'paid_amount' => 'float',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }
}

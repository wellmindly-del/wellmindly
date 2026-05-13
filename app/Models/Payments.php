<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'name',
        'email',
        'phone',
        'amount',
        'notes',
        'order_id',
        'payment_id',
        'transaction_id',
        'signature',
        'status',
        'currency',
        'receipt',
        'method',
        'bank',
        'wallet',
        'vpa',
        'card_id',
        'card_last4',
        'card_network',
        'paid_at',
    ];

    /**
     * Relation: Each payment belongs to one therapy booking.
     */
    public function booking()
    {
        return $this->belongsTo(TherapyBooking::class, 'booking_id');
    }

    /**
     * Check if payment is successful.
     */
    public function isSuccessful()
    {
        return $this->status === 'success';
    }

    /**
     * Automatically cast timestamps.
     */
    protected $casts = [
        'paid_at' => 'datetime',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StripeTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'stripe_id',
        'type',
        'amount',
        'currency',
        'status',
        'client_secret',
        'payment_method',
        'payment_method_types',
        'charge_id',
        'receipt_url',
        'metadata',
        'raw_response',
        'verified_at',
    ];

    protected $casts = [
        'amount'     => 'decimal:2',
        'verified_at'=> 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(TherapyBooking::class, 'booking_id');
    }

    public function payment()
    {
        return $this->hasOne(Payments::class, 'transaction_id');
    }

    public function getMetadataArrayAttribute()
    {
        return json_decode($this->metadata, true) ?? [];
    }

    public function getRawResponseArrayAttribute()
    {
        return json_decode($this->raw_response, true) ?? [];
    }

    public function getPaymentMethodTypesArrayAttribute()
    {
        return json_decode($this->payment_method_types, true) ?? [];
    }

    public function isSuccessful(): bool
    {
        return $this->status === 'succeeded';
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['pending', 'requires_payment_method', 'requires_confirmation', 'requires_action']);
    }
	
	 public function therapistDetails()
    {
        return $this->hasOne(TherapistDetails::class, 'user_id', 'therapist_id');
    }

    public function isFailed(): bool
    {
        return in_array($this->status, ['failed', 'canceled']);
    }
}
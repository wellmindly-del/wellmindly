<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawalRequest extends Model
{
    use HasFactory;

    protected $table = 'withdrawal_requests';

    protected $fillable = [
        'therapist_id',
        'amount',
        'bank_name',
        'bank_account_number',
        'account_holder_name',
        'bank_ifsc_code',
        'branch_name',
        'swift_code',
        'status',
        'payment_receipt',
        'reject_reason',
		 'action_at',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopePending($query)
    {
        return $query->where('status', 0);
    }
   
    public function scopeRejected($query)
    {
        return $query->where('status', 2);
    }

    public function therapist()
    {
        return $this->belongsTo(User::class);
    }

    public function therapistdetail()
    {
        return $this->belongsTo(TherapistDetails::class,'therapist_id','user_id');
    }

    public function activate()
    {
        $this->status = 1;
        return $this->save();
    }

    public function deactivate()
    {
        $this->status = 2;
        return $this->save();
    }



}

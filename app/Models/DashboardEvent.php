<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
 
class DashboardEvent extends Model
{
    use HasFactory;
 
    protected $fillable = ['user_id', 'event_name', 'logged_at'];
 
    protected $casts = ['logged_at' => 'datetime'];
 
    // No updated_at needed
    const UPDATED_AT = null;
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UniversityPasswordOtp extends Model
{
    use HasFactory;

    protected $table = 'university_password_otps'; // table name

    protected $fillable = [
        'email',
        'otp',
        'expires_at',
    ];

    public $timestamps = true; // created_at, updated_at
}

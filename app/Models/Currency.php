<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Currency extends Model
{
    use HasFactory;

    protected $table = 'currencies';

    protected $fillable = ['code', 'symbol', 'is_active'];

    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }
}

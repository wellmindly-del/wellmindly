<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteDetail extends Model
{
    use HasFactory;

    protected $table = 'website_detail_tbl';

    protected $fillable = ['name', 'data', 'type'];

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'data', 'code');
    }
}

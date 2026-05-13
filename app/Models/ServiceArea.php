<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceArea extends Model
{
    use HasFactory;

    protected $table = 'serviceareas';
    protected $fillable = [
        'name',
        'description',
        'status',
        'added_by',
    ];

    public function service()
    {
        return $this->hasMany(Service::class, 'service_area');
    }
    
}

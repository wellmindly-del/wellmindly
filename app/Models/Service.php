<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';
    protected $fillable = [
        'service_name',
        'service_details',
        'service_area',
        'service_duration',
        'what_brings_you_to_therapy',
        'status',
        'added_by',
        'price_india',
        'price_outside_india',
        'service_image',
        'price',
        'currency'
    ];
 
    public function serviceArea()
    {
        return $this->belongsTo(ServiceArea::class, 'service_area');
    }
    
      /**
     * Relation with User
     */
    public function servicedata()
    {
        return $this->belongsTo(TherapistServices::class);
    }
    
}

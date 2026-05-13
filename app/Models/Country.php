<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Country extends Model
{
   use HasFactory;

    protected  $table = 'countries';
    protected $fillable = [
                        'name',
                        'iso3',
                        'iso2',
                        'nicename'
                        ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fms extends Model
{
    protected  $table = 'fm_shows';
    protected $fillable = [
                         'name'
                        ];
}

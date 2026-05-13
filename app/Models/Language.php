<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected  $table = 'countries';
    protected $fillable = [
                         'code',
                         'name',
                         'native_name',
                         'direction'
                        ];
}

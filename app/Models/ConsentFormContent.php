<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsentFormContent extends Model
{
    protected $table = 'consent_form_contents';

    protected $fillable = [
        'section_key',
        'section_label',
        'content_type',
        'content_data',
        'parent_section',
        'position',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

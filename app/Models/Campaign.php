<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $table = 'campaigns';

    protected $fillable = [
        'name',
        'description',
        'type',
        'mail_template',
        'mail_from',
        'mail_subject',
        'time_difference',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    /* ── Relationships ── */

    /** Users linked to this campaign (pivot) */
    public function campaignUsers()
    {
        return $this->hasMany(CampaignUser::class, 'campaign_id');
    }

    /** Direct users through pivot */
    public function users()
    {
        return $this->belongsToMany(User::class, 'campaign_users', 'campaign_id', 'user_id')
                    ->withTimestamps();
    }
	
	public function campaignSubscribers()
{
    return $this->hasMany(CampaignSubscriber::class, 'campaign_id');
}

public function subscribers()
{
    return $this->belongsToMany(
        NewsletterSubscriber::class,
        'campaign_subscribers',
        'campaign_id',
        'subscriber_id'
    );
}

    /* ── Scopes ── */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
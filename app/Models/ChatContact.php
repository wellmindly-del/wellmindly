<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatContact extends Model
{
    protected $table = 'chatmessage_contacts';

    protected $fillable = [
        'user_id',
        'contact_user_id',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    // ── Relations ──────────────────────────────────────────────────

    public function contactUser()
    {
        return $this->belongsTo(User::class, 'contact_user_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
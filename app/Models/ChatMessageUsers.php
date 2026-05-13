<?php

// =====================================================================
// FILE 2a: app/Models/ChatMessage.php
// =====================================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatMessageUsers extends Model
{
    use SoftDeletes;

    protected $table = 'messagingchat_messages';

    protected $fillable = [
        'send_from',
        'send_to',
        'message',
        'send_date',
        'seen',
        'deleted_by',
		'file_path',
		'file_name',
		'file_size',
		'file_type',
		'mime_type'
		
		
    ];
	

    protected $casts = [
        'send_date' => 'datetime',
    ];

    // ── Relations ──────────────────────────────────────────────────

    public function sender()
    {
        return $this->belongsTo(User::class, 'send_from');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'send_to');
    }

    // ── Scopes ─────────────────────────────────────────────────────

    /**
     * Get conversation between two users
     */
    public function scopeConversation($query, $userA, $userB)
    {
        return $query->where(function ($q) use ($userA, $userB) {
            $q->where('send_from', $userA)->where('send_to', $userB);
        })->orWhere(function ($q) use ($userA, $userB) {
            $q->where('send_from', $userB)->where('send_to', $userA);
        });
    }

    /**
     * Unseen messages for a user
     */
    public function scopeUnseenFor($query, $userId)
    {
        return $query->where('send_to', $userId)->where('seen', '0');
    }
}


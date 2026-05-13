<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatMesseges extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'chat_messeges';
    protected $fillable = [
        'question',
        'question_type',
        'previous_id',
        'answer',
        'status',
        'main_id',
        'condition_answer',
        'note_messege',
        'name'
    ];
 
   
    
}

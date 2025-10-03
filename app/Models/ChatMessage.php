<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $table = 'chat_messages';
    protected $fillable = ['chat_id',
        'sender_id',
        'message',
        'isSelected',
        'sent_in_date',
        'sent_in_time',];

    public function user()
    {
        return $this->belongsTo(User::class, 'sender_id','id');
    }

    public function chat()
    {
        return $this->belongsTo(Chat::class, 'chat_id');
    }
}

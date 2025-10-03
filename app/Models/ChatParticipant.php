<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatParticipant extends Model
{
    use HasFactory;

    protected $table = 'chat_participants';
    protected $fillable = ['chat_id',
        'user_id'];

    public function user()
    {
        return $this->hasone(User::class, 'id','user_id');
    }
    public function chats()
    {
        return $this->belongsTo(Chat::class, 'chat_id');
    }
    public function scopeOtherParticipant($query,int $userId)
    {
        return $query->whereHas('chats', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->get();
    }
}

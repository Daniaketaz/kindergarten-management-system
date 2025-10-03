<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'chats';
    protected $fillable = ['id','isSelected',];

    public function participants()
    {
        return $this->hasMany(ChatParticipant::class, 'chat_id');

    }


    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'chat_id');

    }

    public function lastMessage()
    {
        return $this->hasOne(ChatMessage::class, 'chat_id') ->latest('updated_at');
    }


    public function scopeHasParticipant($query, int $userId)
    {
        return $query->whereHas('participants', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->get();

    }

    public function scopeChatOfParticipants($query, int $firstUserId, int $secondUserId)
    {
        return $query->whereHas('participants', function ($query) use ($firstUserId) {
                $query->where('user_id', $firstUserId);
            })->whereHas('participants', function ($query) use ($secondUserId) {
                $query->where('user_id', $secondUserId);
            })->first() ?? null;
    }

}

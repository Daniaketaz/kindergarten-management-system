<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
       'id', 'role_id',
        'user_name','password','first_name','last_name','birthdate','mobile','address','email','photo', 'fcm_token'
    ];
    public function participant(){
        return $this->hasMany(ChatParticipant::class,'user_id');
    }
    public function isParticipantInChat($chatId)
    {
        return $this->chats()->where('chats.id', $chatId)->exists();
    }

    public function chats()
    {
        return $this->belongsToMany(Chat::class, 'chat_participants');
    }

    public function senderComplaints(){
        return $this->hasMany(Complaint::class,'sender_id');
    }
    public function receiverComplaints(){
        return $this->hasMany(Complaint::class,'receiver_id');
    }
    public function messageNotifications()
    {
        return $this->hasMany(MessageNotification::class,'receiver_id');
    }
    public function complaintNotifications()
    {
        return $this->hasMany(ComplaintNotification::class,'receiver_id');
    }
    public function role(){
        return $this->belongsTo(Role::class);
    }

    public function student(){
        return $this->hasOne(Student::class);
    }
    public function teacher(){
        return $this->hasOne(Teacher::class);
    }

    public function superTeacher(){
        return $this->hasOne(SuperTeacher::class);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token', 'created_at' ,'updated_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}

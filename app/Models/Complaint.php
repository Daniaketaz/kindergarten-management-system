<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $table = 'complaints';
    protected $fillable = ['sender_id',
        'receiver_id',
        'complaint_text',
        'complaint_status',
        'sent_in_date',
        'sent_in_time'];
    public function user()
    {
        return $this->belongsTo(User::class,'sender_id');
}
}

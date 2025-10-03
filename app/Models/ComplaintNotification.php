<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintNotification extends Model
{
    use HasFactory;

    protected $table = 'complaint_notifications';
    protected $fillable =
        ['complaint_id',
            'receiver_id',
            'date',];
}

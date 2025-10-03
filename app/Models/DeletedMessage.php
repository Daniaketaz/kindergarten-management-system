<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeletedMessage extends Model
{
    use HasFactory;

    protected $table = 'deleted_messages';
    protected $fillable = [
        'message_id',
        'deleter_id'
    ];

}

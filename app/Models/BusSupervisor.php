<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusSupervisor extends Model
{
    use HasFactory;

    protected $table = 'bus_supervisors';

    protected $guarded = [
        'user_id',
        'bus_id'];
}

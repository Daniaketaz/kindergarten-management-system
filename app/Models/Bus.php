<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    use HasFactory;

    protected $table = 'buses';
    protected $fillable = ['bus_number', 'driver_name', 'driver_mobile', 'bus_rout'];

    public function busStops():HasMany
    {
        return $this->hasMany(BusStop::class, 'bus_id');
    }
}

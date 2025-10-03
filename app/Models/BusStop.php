<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusStop extends Model
{
    use HasFactory;

//    protected $table = 'bus_stops';
    protected $fillable = [
        'bus_stop_number',
        'bus_stop_location',
        'bus_id',
        'students_number',];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}

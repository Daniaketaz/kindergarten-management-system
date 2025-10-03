<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable=['id','user_id','father_name','mother_name','father\'s_job','mother\'s_job'
                            ,'allergic','bus_stop_id','class_id','attendance_days','absence_days'
                            ,'visual_certificate'];

    protected $hidden=['created_at','updated_at'];
    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
    public function bus(){
        return $this->belongsTo(Bus::class,'Bus_id');
    }
    //updates
    public function classNumber(){
        return $this->belongsTo(class_number::class,'class_id');
    }
    public function busStop()
    {return $this->belongsTo(BusStop::class,);}

    public function marks(){
        return $this->hasMany(StudentMark::class,'student_id');
    }
}

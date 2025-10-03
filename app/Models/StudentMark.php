<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentMark extends Model
{
    use HasFactory;
    protected $fillable=['mark','student_id','subject_id'];
    protected $hidden=['created_at','updated_at'];
    public function student(){
        return $this->belongsTo(Student::class,'student_id');
    }
    public function subject(){
        return $this->belongsTo(subjectPart::class,'subject_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;
    protected $fillable=["name"];
    protected $hidden=['created_at','updated_at'];

    public function teacherSubject(){
        return $this->hasMany(Teacher_subject::class,'subject_id');
    }
//remove
    public function teachers(){
        return $this->belongsToMany(Teacher::class, 'teacher_subject');
    }

    public function ExamSubjects(){
        return $this->hasMany(ExamSubject::class,'subject_id');
    }

    public function subjectParts(){
        return $this->hasMany(subjectPart::class,'subject_id');
    }

}

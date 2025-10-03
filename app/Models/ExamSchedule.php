<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    use HasFactory;
    protected $fillable = ["class_id"];
    protected $hidden=["created_at","updated_at"];
//one
    public function classs(){
        return $this->belongsTo(classs::class,'class_id');
    }
//many
    public function ExamSubjects(){
        return $this->hasMany(ExamSubject::class,'exam_id');
    }
}

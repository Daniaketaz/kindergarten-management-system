<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSubject extends Model
{
    use HasFactory;

    protected $fillable = ["time", "date", "subject_id", "exam_id"];
    protected $hidden=["created_at","updated_at"];

    public function ExamSchedule(){
        return $this->belongsTo(ExamSchedule::class,'exam_id');
    }
    public function subject(){
        return $this->belongsTo(Subject::class,'subject_id');
    }
}

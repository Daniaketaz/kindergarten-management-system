<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class subjectPart extends Model
{
    use HasFactory;
    protected $fillable=['subject_id','part_name'];
    protected $hidden=['created_at','updated_at'];

    public function subject(){
        return $this->belongsTo(Subject::class,'subject_id');
    }

    public function marks(){
        return $this->hasMany(StudentMark::class,'subject_id');
    }
}

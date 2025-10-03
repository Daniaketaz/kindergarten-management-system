<?php

namespace Database\Seeders;

use App\Models\ExamSubject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExamSubjecrSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ExamSubject::create(["id"=>1,"subject_id"=>1,"exam_id"=>1]);
        ExamSubject::create(["id"=>2,"subject_id"=>2,"exam_id"=>1]);
        ExamSubject::create(["id"=>3,"subject_id"=>3,"exam_id"=>1]);
    }
}

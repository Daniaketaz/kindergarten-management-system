<?php

namespace App\Http\Controllers;

use App\Models\class_number;
use App\Models\classs;
use App\Models\ExamSchedule;
use App\Models\ExamSubject;
use App\Models\Student;
use App\Models\Subject;
use App\Traits\NotificationTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SuperTeacherController extends Controller
{
    ////todo 5
    use NotificationTrait;

    public function SuperTeacherDetails(){
        $data=['First Name'=>auth()->user()->first_name,
                'Last Name'=>auth()->user()->last_name,
                'Photo '=> auth()->user()->photo,
                'Class '=>auth()->user()->superTeacher->classs->name];
        return response()->json($data);
    }


    public function ShowClassesNumber(){
        $classedNumber=auth()->user()->superTeacher->classs;
        $classses=collect();
        foreach ($classedNumber->classNumber as $item){
            $classses->push([
                'Class Number'=>$item->ClassNumber,
                'Class Number id'=>$item->id
            ]);
        }
        return response()->json($classses);
    }

   public function showClassStudents($id){
            $data=auth()->user()->superTeacher->classs->classNumber->find($id);
            if($data==null) return response()->json('class number dosnt exists');


                $students = collect();
                foreach ($data->student as $student) {
                    $students->push([
                        'first_name' => $student->user->first_name,
                        'last_name' => $student->user->last_name,
                        'student_id' => $student->id,
                    ]);
                }

                return response()->json(['status' => 1, 'students' => $students]);
            }

            public function showScheduale($id){

                $class =auth()->user()->superTeacher->classs->classNumber->find($id);
                if($class==null)return response()->json('class number dosnt exists');
                else $class=$class->schedual;

                $lessons = collect();
                foreach ($class->week_s_day as $week){
                    foreach ($week->lessons as $le){
                        $lessons->push([
                            'subject_name'=> $le->teacherSubject->subject_name,
                            'lesson'=>$le->lesson_number,
                            'lesson_id'=>$le->id,
                            'day_of_week'=>$week->day,
                            'day_id'=>$week->id,
                            'class_number'=>$class->classNumber->ClassNumber,
                            'class'=>$class->classNumber->classs->name,
                        ]);
                    }

                }
                return response()->json($lessons);
            }

    public function AbsenceStudents(Request $request)
    {
        ///todo 6
        $userIds = [];

        Validator::make($request->all(), [
            'Student_id' => ['array', 'present']
        ])->validate();

        $absentStudentIds = $request->Student_id;


        $firstStudent = Student::query()->findOrFail($absentStudentIds[0]);
        $class_id = $firstStudent->class_id;
        $allStudents = Student::where('class_id', $class_id)->get();


        $presentStudents = $allStudents->whereIn('id', $absentStudentIds);
        $absentStudents = $allStudents->whereNotIn('id', $absentStudentIds);

        foreach ($presentStudents as $student) {
            $student->increment('attendance_days');
        }
        foreach ($absentStudents as $student) {
            $student->increment('absence_days');
            /// todo check 1
            $userIds[] = $student->user->id;
        }
        $this->sendNotificationToGroup($userIds, 'طفلكم لم يحضر إلى الروضة اليوم',
            " نحن نهتم بسلامة ورفاهية طفلكم
        يرجى التأكد من أن هذا الغياب مبرر، ونتمنى أن يكون الطفل في حالة صحية جيدة ");
        return response()->json('done');

    }

    public function ShowSubjects()
    {
        $subjects = Subject::all();
        return response()->json($subjects);
    }

    public function ExamSchedule(Request $request)
    {
        Validator::make($request->all(), [
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classses,id',
            'date' => 'required|date_format:Y-m-d',
            'time' => 'required|date_format:H:i',
        ])->validate();

        $class = classs::findOrFail($request->class_id);

        if ($class->ExamSchedule === null) {
            $examSchedule = ExamSchedule::create(['class_id' => $request->class_id]);
        } else {
            $examSchedule = $class->ExamSchedule;
        }

        $existingExamSubject = $examSchedule->ExamSubjects()->
        where('subject_id', $request->subject_id)->first();

        if ($existingExamSubject === null) {
            $data = ExamSubject::create([
                'subject_id' => $request->subject_id,
                'time' => $request->time,
                'date' => $request->date,
                'exam_id' => $examSchedule->id
            ]);
///todo 4
//            $classnumbers = $class->classNumber;
//            foreach ($classnumbers as $classnumber){
//            $subjectName = Subject::find($request->subject_id)['name'];
//                $studentsIds=$classnumber->student->with('user.id');
//            $this->sendNotificationToGroup($studentsIds, 'حان وقت الجد',
//                " إلى جدول الامتحان $subjectName تم إضافة مادة");}
            return response()->json($data);

        } else {
            return response()->json(['message' => 'This subject has already been added.'], 400);
        }
    }

    public function showStudentsMarks($classNumberId){
        $students=class_number::find($classNumberId)->student;

        $marks=collect();
        foreach ($students as $student){
            $datas=$student->marks;
            $subjectsmarks=collect();
            foreach ($datas as $data){
                $subjectsmarks->push([
                    'Subject name'=>$data->subject->part_name,
                    'Mark'=>$data->mark
                ]);
            }
            $marks->push([
                'First name'=>$student->user->first_name,
                'Last name'=>$student->user->last_name,
                'Marks'=>$subjectsmarks
            ]);
        }
        return response()->json($marks);
    }
//added
    public function deleteExamSchedule(){
        $class= auth()->user()->superTeacher->classs;

        if ($class->ExamSchedule === null) {
            return response()->json('Exam Schedule does not exists');
        } else {
            $schedule=$class->ExamSchedule;
            foreach ($schedule->ExamSubjects as $examSubject){
                $examSubject->delete();}
            $schedule->delete();
            return response()->json('deleted successfully');
        }
    }
//added
    public function SearchByName(Request $request){
        Validator::make($request->all(), [
            'First_Name'=>'required|string'
        ])->validate();
        $classes=auth()->user()->superTeacher->classs->classNumber;
        $students=collect();
        foreach ($classes as $class){
            foreach ($class->student as $student ) {
                if($student->user->first_name==$request->First_Name){
                    $students->push([
                        'First Name'=>$student->user->first_name,
                        'Last Name'=> $student->user->last_name,
                        'Student_id'=>$student->id
                    ]);
                }
            }

        }
        return response()->json($students);
    }
}

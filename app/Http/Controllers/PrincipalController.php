<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\BusStop;
use App\Models\BusSupervisor;
use App\Models\Chat;
use App\Models\class_number;
use App\Models\classs;
use App\Models\Lesson;
use App\Models\Principal;
use App\Models\Schedual;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SuperTeacher;
use App\Models\Teacher;
use App\Models\Teacher_subject;
use App\Models\User;
use App\Models\week_s_day;
use App\Traits\NotificationTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PrincipalController extends Controller
{
    use NotificationTrait;

    public function createStudent()
    {
        $user = new User($this->validationUser());
        $user->password = Hash::make(request('password'));
        $user->role_id = 3;
        $token = $user->createToken('auth_token')->accessToken;
        $user->save();
        $student = new Student($this->validationStudent());
        $student->user_id = $user->id;
        $student->class_id = request('class_id');
        $student->save();
        if (!is_null($student->bus_stop_id))
            BusStop::query()->where('id', $student->bus_stop_id)->increment('students_number');
        return response()->json([
            'status' => 1,
            'data' => $user,
            'data2' => $student,
            'message' => 'Registered successfully',
            'token' => $token
        ]);

    }

    public function validationUser()
    {
        return request()->validate([
            'user_name' => ['required', 'string', 'max:30', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'unique:users'],
            'first_name' => ['required', 'string', 'max:30'],
            'last_name' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email'],
            'mobile' => ['required', 'string', 'max:13'],
            'birthdate' => ['required', 'date_format:Y-m-d'],
            'address' => ['string'],
        ]);

    }

    public function validationStudent()
    {
        return request()->validate([
            'father_name' => ['required', 'string', 'max:30'],
            'mother_name' => ['required', 'string', 'max:30'],
            'class_id' => ['required', 'exists:class_numbers,id'],
            'father\'s_job' => ['string'],
            'mother\'s_job' => ['string'],
            'allergic' => ["string", "required"],
            'bus_stop_id' => ['nullable', 'exists:bus_stops,id']

        ]);

    }




    public function createPrincipal()
    {
        $user = new User($this->validationUser());
        $user->password = Hash::make(request('password'));
        $user->role_id = 4;
        $token = $user->createToken('auth_token')->accessToken;
        $user->save();
        $principle = new Principal();
        $principle->user_id = $user->id;
        $principle->save();
        return response()->json([
            'status' => 1,
            'data' => $user,
            'data2' => $principle,
            'message' => 'Registered successfully',
            'token' => $token
        ]);

    }


    public function createUserr()
    {
        $user = new User($this->validationUser());
        $user->password = Hash::make(request('password'));

        $token = $user->createToken('auth_token')->accessToken;
        $user->save();


        return response()->json([$user]);
    }

  public function createSuperTeacher(Request $request){
        $user = new User($this->validationUser());
        $user->password = Hash::make(request('password'));
        $user->role_id = 1;
        $token = $user->createToken('auth_token')->accessToken;
        $user->save();
        $superteacher=new SuperTeacher();
        $superteacher->user_id=$user->id;
        $superteacher->save();
        Validator::make($request->all(), [
           'class_id'=>['required','exists:classses,id']
        ])->validate();
        $class=classs::find($request->class_id)
            ->update(['super_teacher_id' => $superteacher->id]);

        return response()->json([
            'status' => 1,
            'data' => $user,
            'data2'=>$superteacher,
            'message' => 'Registered successfully',
            'token' => $token
        ]);
    }


    public function createTeacher()
    {
        $user = new User($this->validationUser());
        $user->password = Hash::make(request('password'));
        $user->role_id = 2;
        $token = $user->createToken('auth_token')->accessToken;
        $user->save();
        $teacher = new Teacher($this->validationTeacher());
        $teacher->user_id = $user->id;
        $teacher->save();

        return response()->json([
            'status' => 1,
            'data' => $user,
            'data2' => $teacher,
            'message' => 'Registered successfully',

        ]);

    }

    public function validationTeacher()
    {
        return request()->validate([
            'salary' => ['required'],
            'date_of_hiring' => ['required', 'date_format:Y-m-d'],
            'experiences' => ['string']
        ]);

    }

    // todo 10
    public function storeBusSupervisor()
    {
        $user = new User($this->validationUser());
        $user->password = Hash::make(request('password'));
        $user->createToken('auth_token')->accessToken;
        $user->role_id = 5;
        $token = $user->createToken('auth_token')->accessToken;
        $user->save();
        $busSupervisor = new BusSupervisor($this->validationSupervisor());
        $busSupervisor->user_id = $user->id;
        if (request()->has('bus_id')) {
            $busSupervisor->bus_id = request('bus_id');
        }
        $busSupervisor->save();
        return response()->json(['user_token' => $token, 'user info' => $user, 'bus supervisor info' => $busSupervisor]);

    }

    // todo 11
    public function validationSupervisor(): array
    {
        return request()->validate([
            'bus_id' => ['nullable', 'exists:buses,id']
        ]);
    }

    public function storeBus(Request $request)
    {
        $validatedData = $request->validate([
            'bus_number' => 'required|string|max:20|unique:buses,bus_number|alpha_num',
            'bus_rout' => 'required|string|max:300',
            'driver_name' => 'required|string|max:50|alpha',
            'driver_mobile' => 'required|string|max:20|regex:/^(\+?\d{1,3}[- ]?)?\d{10}$/',
        ]);
        $bus = Bus::query()->create($validatedData);
        return response()->json(['message' => 'Bus created successfully', 'bus' => $bus], 201);

    }

    public function storeBusStop(Request $request)
    {
        $validatedData = $request->validate([
            'bus_stop_number' => 'required|string|max:20|unique:buses,bus_number|alpha_num',
            'bus_stop_location' => 'required|string|max:300',
            'bus_id' => 'required|exists:buses,id',
        ]);
        $bus = Bus::findOrFail($validatedData['bus_id']);
        $busStop = $bus->busStops()->create($validatedData);
        return response()->json(['message' => 'Bus stop created successfully', 'bus_stop' => $busStop], 201);
    }


//-------------------------------------------------------------------
    public function finalizeGrading()
    {
        $student = Student::query();
        $student->update(['visual_certificate' => true]);
        $studentId = $student->pluck('user_id');
        $this->sendNotificationToGroup($studentId, 'حان وقت النتائج', "تم تنزيل العلامات  في التطبيق الرجاء الاطلاع عليها ");
        return response()->json('certifications are visual now');
    }

    public function getBusRout()
    {
        return Bus::query()->get(['id', 'bus_number', 'bus_rout',]);
    }

    public function getBusStop(Request $request)
    {
        $busId = $request->bus_id;
        if ($request->has('bus_id'))
            return BusStop::query()->where('bus_id', $busId)->get(['id', 'bus_stop_number', 'bus_stop_location']);
    }

    public function addAdvertisement(Request $request): JsonResponse
    {
        $students = User::query()->where('role_id', 3)->get();
        if ($students->isNotEmpty()) {
            $this->sendNotificationToGroup(
                $students->pluck('id'),
                'إعلان جديد',
                "   {$request->input('body')} ، بتاريخ {$request->input('date')} ، في الساعة  {$request->input('time')}"
            );
            return response()->json(['message' => 'Advertisement created and notifications sent successfully'], 201);
        } else
            return response()->json(['message' => 'Advertisement could not be sent because there are not any student']);
    }

    public function getAllChats()
    {
        $chats = Chat::with(['participants.user', 'lastMessage'])->get();
        $allChats = $chats->filter(function ($chat) {
            $roleIds = $chat->participants->pluck('user.role_id');

            if ($roleIds->contains(3) && $roleIds->contains(2)) {
                return true;
            } else return false;
        })->map(function ($chat) {
            return [
                'chat_id' => $chat->id,
                'participants' => $chat->participants->pluck('user.user_name'),
                'lastMessage' => $chat->lastMessage ? [
                    'message' => $chat->lastMessage->message,
                    'sent_in_date' => $chat->lastMessage->sent_in_date,
                    'sent_in_time' => $chat->lastMessage->sent_in_time,
                ] : null,
            ];
        });

        return response()->json($allChats);
    }

    public function getMessagesByChatId(Request $request)
    {
        $chatId = $request->chat_id;
        $chat = Chat::query()->find($chatId);
        if (!$chat) {
            return response()->json(['message' => 'chat not found'], 404);
        }
        $messages = $chat->messages->map(function ($message) {
            return [
                'message' => $message->message,
                'sender_name' => $message->user->user_name,
                'sender_photo' => $message->user->photo,
                'sent_in_date' => $message->sent_in_date,
                'sent_in_time' => $message->sent_in_time,
            ];
        });
        return response()->json($messages);
    }



    public function showClasses(){
        $classes=classs::all();
        $c=collect();
        foreach ($classes as $clas){
            $c->push([
                'id'=>$clas->id,
                'class'=>$clas->name,
                'SuperTeacher First Name'=>$clas->superTeacher->user->first_name,
                'SuperTeacher Last Name'=>$clas->superTeacher->user->last_name
            ]);
        }
        return response()->json($c);
    }

    public function ShowClassesNumber($id){
        $classedNumber=classs::find($id);

        $classses=collect();
        foreach ($classedNumber->classNumber as $item){
            $classses->push([
                'Class Number'=>$item->ClassNumber,
                'Class Number id'=>$item->id
            ]);
        }
        return response()->json($classses);
    }

    public function startKG(){
        DB::table('scheduals')->update(['currentWeekNumber'=>0]);
        return response()->json('done');

    }

    public function showTeachers(){
    $users=User::all();
        $teacherData=collect();
        foreach ($users as $user){
                $Subjects=collect();
                if($user->teacher!=null){
                $teacherSubjects=$user->teacher->teacherSubject;
                foreach ($teacherSubjects as $subject){
                    $Subjects->push([
                        'name'=>$subject->subject_name,
                    ]);
                }
                $teacherData->push([
                    'Teacher id'=>$user->teacher->id,
                    'First name'=>$user->first_name,
                    'Last name'=>$user->lasdt_name,
                    'experiences'=>$user->teacher->experiences,
                    'date_of_hiring'=>$user->teacher->date_of_hiring,
                    'salary'=>$user->teacher->salary,
                    'Subjects'=>$Subjects
                ]);
            }}
        return response()->json(['data'=>$teacherData,'status'=>200]);
    }

    public function addTeacherSubject(Request $request){
        Validator::make($request->all(),[
            'teacher_id'=>['required','exists:teachers,id'],
            'subject_id'=>['required','exists:subjects,id']
        ])->validate();
        $teacherSubjects=new Teacher_subject() ;
        $teacherSubjects->subject_id=$request->subject_id;
        $teacherSubjects->teacher_id=$request->teacher_id;
        $teacherSubjects->subject_name=Subject::find($request->subject_id)->name;
        $teacherSubjects->save();
        return response()->json('added successfully');

    }

    public function addSchedule(Request $request){
        Validator::make($request->all(),[
            'classNumber_id'=>['required','exists:class_numbers,id'],
            'day'=>['string'],
            'lesson_number'=>['string'],
            'teacher_subject_id'=>['required','exists:teacher_subjects,id'],
        ])->validate();
        $class = class_number::findOrFail($request->classNumber_id);

        if ($class->schedual === null) {
            $Schedule = Schedual::create(['classNumber_id' => $request->classNumber_id]);
        } else {
            $Schedule = $class->schedual;
        }
        $day = $Schedule->week_s_day->where('day', $request->day)->first();

        if ($day === null) {
            $day = week_s_day::create(['day' => $request->day,
                'schedual_id' => $Schedule->id]);
        }

        $lesson = $day->lessons->where('lesson_number', $request->lesson_number)
            ->where('teacher_subject_id', $request->teacher_subject_id)
            ->first();

        if ($lesson === null) {
            $lesson = Lesson::create([
                'week_s_day_id' => $day->id,
                'teacher_subject_id' => $request->teacher_subject_id,
                'lesson_number' => $request->lesson_number
            ]);

            return response()->json('added successfully');
        } else {
            return response()->json('this lesson already exists');
        }
    }
    public function showClassSchedule($id){
        $scheduales = class_number::find($id)->schedual->
        with('week_s_day.lessons.teacherSubject')->first();
        $lessons = collect();
        foreach ($scheduales->week_s_day as $week){
            foreach ($week->lessons as $le){
                $lessons->push([
                    'day_of_week'=>$week->day,
                    'lesson'=>$le->lesson_number,
                    'subject_name'=> $le->teacherSubject->subject_name,


                ]);
            }

        }

        return response()->json(['lessons'=>$lessons]);


    }


    public function lessons(){
    $lessons=Lesson::query()->pluck('lesson_number');
        return response()->json($lessons->unique());
    }
    public function daysofweek(){
        $day = week_s_day::query()->pluck('day');
        return response()->json($day->unique());
        }

}


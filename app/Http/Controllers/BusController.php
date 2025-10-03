<?php

namespace App\Http\Controllers;


use App\Models\Bus;
use App\Models\BusSupervisor;
use App\Models\User;
use App\Traits\NotificationTrait;
use Illuminate\Http\Request;

class BusController extends Controller
{
    use NotificationTrait;

    public function busSupervisorName(Request $request)
    {
        return response()->json(['name'=>auth()->user()->user_name]);

    }

    public function startTour(Request $request)
    {
        $startTime = $request['start_time'];
        $this->sendNotificationToGroup(array_column($this->getStudents(), 'user_id'), "بدء جولة الباص",
            " $startTime بدأ باص  ابنكم انطلاقه في الساعة ");
        return response()->json('notification have been send successfully', 200);
    }

    public function getStudents()
    {
        $busSupervisor = BusSupervisor::query()->where('user_id', auth()->user()->id);
        $busId = $busSupervisor->first()['bus_id'];
        $busStops = Bus::query()->find($busId)->busStops;
        $students=[];
        foreach ($busStops as $busStop) {
            foreach ($busStop->students as $student) {
                $students[] = [
                    'user_id' => $student->user_id,
                    'student_id' => $student->id,
                    'student_name' => User::query()->find($student->user_id)->user_name,
                    'stop_number' => $busStop->bus_stop_number];
            }
        }
        return $students;
    }

    public function studentBoarded(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|array|exists:users,id',
            'start_time' => 'required']);
        $userIds = $data['user_id'];
        $startTime = $data['start_time'];
        $this->sendNotificationToGroup($userIds, "الطالب ركب الباص",
            " لقد استقل ابنكم الباص في الساعة $startTime ، نحن نتمنى له يوماً رائعاً في روضتنا");
        return response()->json('notification have been send successfully', 200);
    }

    public function studentNotBoarded(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|array|exists:users,id']);
        $userIds = $data['user_id'];
        $this->sendNotificationToGroup($userIds, "الطالب لم يركب الباص",
            "لقد فات الباص ابنكم
             تأكدوا من سلامة ابنكم ، وأعلموا المدرسة في حال حدوث أي طالرئ");
        return response()->json('notification have been send successfully', 200);
    }

    public function addNote(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|array|exists:users,id',
            'note' => 'required|string'
        ]);
        $userIds = $data['user_id'];
        $this->sendNotificationToGroup($userIds, "لدى مشرفة الباص تنبيه طارئ", $data['note']);
        return response()->json('notification have been send successfully', 200);
    }
}

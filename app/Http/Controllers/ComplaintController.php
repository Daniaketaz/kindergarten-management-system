<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\User;
use App\Traits\NotificationTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    use NotificationTrait;

    public function selectReceiver()
    {
        $classNumber = auth()->user()->student->classNumber;
        $schedual = $classNumber->schedual
            ->with('week_s_day.lessons.teacherSubject.teacher')->first();
        $teachers = collect();
        foreach ($schedual->week_s_day as $week_s_day) {
            foreach ($week_s_day->lessons as $lesson) {
                $user = $lesson->teacherSubject->teacher->user;
                $teacherName = $user->user_name;
                $userId = $user->id;
                $teachers[] =
                    [
                        'role' => 'teacher',
                        'user_id' => $userId,
                        'user_name' => $teacherName
                    ];
            }
        }
        $supervisor = $classNumber->classs->superTeacher;

        $teachers[] =
            [
                'role' => 'supervisor',
                'user_id' => $supervisor->user_id,
                'user_name' => $supervisor->user->user_name
            ];
        return $teachers;

    }

    public function sendComplaint(Request $request)
    {
        $data = $request->validate(['receiver_id' => 'required | exists:users,id',
            'complaint_text' => 'required|string']);
        $sentInDate = Carbon::now('Asia/Damascus')->format('Y-m-d');
        $sentInTime = Carbon::now('Asia/Damascus')->format('H:i');
        $receiver_id = $data['receiver_id'];
        $sender = auth()->user();
        Complaint::query()->create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver_id,
            'complaint_text' => $data['complaint_text'],
            'sent_in_date' => $sentInDate,
            'sent_in_time' => $sentInTime
        ]);

        $this->sendNotificationToGroup([$receiver_id], "تم استلام شكوى",
            "يبدون استياءهم من أمر ما  $sender->user_name أهل الطالب
        يرجى مراجعة التفاصيل في بريد الشكاوي");
        return response()->json('complaint have been send successfully', 200);
    }

    public function DisplaySentComplaints()
    {
        $senderComplaints = auth()->user()->senderComplaints;
        foreach ($senderComplaints as $senderComplaint) {
            $receiver = User::query()->find($senderComplaint->receiver_id);
            $item[] = [
                'complaint_id' => $senderComplaint->id,
                'receiver_id' => $senderComplaint->receiver_id,
                'receiver_photo' => $receiver->photo,
                'receiver_name' => $receiver->user_name,
                'complaint_text' => $senderComplaint->complaint_text,
                'complaint_status' => $senderComplaint->complaint_status,
                'complaint_sent_in_date' => $senderComplaint->sent_in_date,
                'complaint_sent_in_time' => $senderComplaint->sent_in_time,
            ];
        }
        return $item;
    }

    public function DisplayReceivedComplaints()
    {
        $receiverComplaints = auth()->user()->receiverComplaints;
        $item = [];
        foreach ($receiverComplaints as $receiverComplaint) {
            $sender = User::query()->find($receiverComplaint->sender_id);
            $item[] = [
                'complaint_id' => $receiverComplaint->id,
                'sender_id' => $receiverComplaint->sender_id,
                'sender_photo' => $sender->photo,
                'sender_name' => $sender->user_name,
                'complaint_text' => $receiverComplaint->complaint_text,
                'complaint_status' => $receiverComplaint->complaint_status,
                'complaint_sent_in_date' => $receiverComplaint->sent_in_date,
                'complaint_sent_in_time' => $receiverComplaint->sent_in_time,
            ];
        }
        return $item;
    }

    public function getComplaint(Request $request)
    {
        return Complaint::query()->find($request->complaint_id);
    }

    public function changeStatus(Request $request)
    {
        $complaintId = $request['complaint_id'];
        $complaintStatus = $request['new_status'];
        $complaint = Complaint::find($complaintId);
        $user = auth()->user();
        if ($complaint->receiver_id == $user->id) {
            $complaint->update(['complaint_status' => $complaintStatus]);
        }
        $this->sendNotificationToGroup([$complaint->sender_id], "تم اتّخاذ إجراء ما بشأن الشكوى التي أرسلتها مسبقاً",
            " $complaintStatus بتغيير حالة الشكوى المرسلة إليه مسبقاً إلى $user->user_name قامت الجهة ");
        return response()->json('complaint status have been changed successfully', 200);
    }

}

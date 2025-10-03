<?php

use App\Http\Controllers\BusController;
use App\Http\Controllers\BusSupervisorController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PrincipalController;
use App\Http\Controllers\studentController;
use App\Http\Controllers\SuperTeacherController;
use App\Http\Controllers\teacherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::post('Login',[Controller::class,'login']);
Route::post('createPrincipal',[PrincipalController::class,'createPrincipal']);
Route::post('logout',[Controller::class,'logout'])->middleware('auth:api');
Route::middleware('auth:api')->get('getUserId',[PrincipalController::class,'getUserId']);
//------------------teacher-----------------
Route::middleware(['auth:api', 'isTeacher'])->group(function () {
    Route::post('addToken', [teacherController::class, 'addToken']);
    Route::get('showSchedualeTeacher', [teacherController::class, 'showSchedualeTeacher']);
    Route::get('showSubjects', [teacherController::class, 'showSubjects']);
    Route::get('showClasses/{subject_id}', [teacherController::class, 'showClasses']);
    Route::get('showStudent/{classNumber_id}', [teacherController::class, 'showStudents']);
    Route::get('showStudentDetails/{id}', [teacherController::class, 'showStudentDetails']);
    Route::get('showAllStudents',[teacherController::class,'showallstudents']);
    Route::post('addMark', [teacherController::class, 'AddSMark']);
});
//-----------------------------student-------------------
Route::middleware(['auth:api', 'isStudent'])->group(function () {
    Route::get('attendanceAndAbsence', [studentController::class, 'attendanceAndAbsence']);
    Route::get('teacherDetails/{id}', [studentController::class, 'teacherDetails']);
    Route::get('showScheduale', [studentController::class, 'showScheduale']);
    Route::get('token', [studentController::class, 'showToken']);
    Route::get('showTeachers', [studentController::class, 'showTeachers']);
    Route::get('studentDetails', [studentController::class, 'studentDetails']);
    Route::get('showMarks', [studentController::class, 'showMarks']);
    Route::get('certification', [studentController::class, 'certification']);
    Route::get('showExamSchedule',[studentController::class,'showExamSchedule']);
});
//------------------------------MANAGEMENT--------------------------
//,'isSuperTeacher'
Route::middleware(['auth:api','isSuperTeacher'])->group(function (){
    Route::get('SuperTeacherDetails', [SuperTeacherController::class, 'SuperTeacherDetails']);
    Route::get('ShowClassesNumber', [SuperTeacherController::class, 'ShowClassesNumber']);
    Route::get('showStudents/{id}', [SuperTeacherController::class, 'showClassStudents']);
    Route::get('showScheduale/{id}', [SuperTeacherController::class, 'showScheduale']);
    Route::post('absenceStudents', [SuperTeacherController::class, 'AbsenceStudents']);
    Route::post('ExamSchedule', [SuperTeacherController::class, 'ExamSchedule']);
    Route::get('ShowStudentsMarks/{classNumberId}',[SuperTeacherController::class,'ShowStudentsMarks']);
    Route::delete('deleteExamSchedule',[SuperTeacherController::class,'deleteExamSchedule']);
    Route::get('SearchByName',[SuperTeacherController::class,'SearchByName']);

});
Route::get('showSubjects', [SuperTeacherController::class, 'ShowSubjects']);
//--------------------------principal----------------------
Route::middleware(['auth:api','isPrincipal'])->group(function () {
    Route::post('createStudent',[PrincipalController::class,'createStudent']);
    Route::post('createTeacher',[PrincipalController::class,'createTeacher']);
    Route::post('createSuperTeacher',[PrincipalController::class,'createSuperTeacher']);
    Route::get('ShowClasses', [PrincipalController::class, 'showClasses']);
    Route::get('ShowClassesNumber/{id}', [PrincipalController::class, 'ShowClassesNumber']);
    Route::get('startKG', [PrincipalController::class, 'startKG']);
    Route::post('addTeacherSubject', [PrincipalController::class, 'addTeacherSubject']);
    Route::post('addSchedule', [PrincipalController::class, 'addSchedule']);
    Route::get('showClassSchedule/{id}', [PrincipalController::class, 'showClassSchedule']);
    Route::get('showPTeachers',[PrincipalController::class,'showTeachers']);
    Route::get('daysofweek',[PrincipalController::class,'daysofweek']);
    Route::get('lessons',[PrincipalController::class,'lessons']);
    Route::post('visulCertificate',[PrincipalController::class,'finalizeGrading']);
});
Route::middleware('auth:api')->group(function () {
//--------------------chat
    Route::post('/broadcasting/auth', function (Request $request) {
        return Broadcast::auth($request);
    });
    Route::post('sendMessage', [MessageController::class, 'sendMessage']);
    Route::post('displayMessages', [MessageController::class, 'displayMessages']);
    Route::post('deleteMessages', [MessageController::class, 'deleteMessages']);
    Route::post('isRead', [MessageController::class, 'isRead']);
    Route::post('deleteMessagesForMe', [MessageController::class, 'deleteMessagesForMe']);
    Route::post('deleteChats', [MessageController::class, 'deleteChats']);
    Route::post('search', [ChatController::class, 'search']);
    Route::get('displayAllChats', [ChatController::class, 'displayAllChats']);
    Route::post('createChat', [ChatController::class, 'createChat']);
    Route::post('displayChat', [ChatController::class, 'displayChat']);

    //--------------------Complaint
    Route::get('selectReceiver', [ComplaintController::class, 'selectReceiver']);
    Route::post('sendComplaint', [ComplaintController::class, 'sendComplaint']);
    Route::get('DisplayReceivedComplaints', [ComplaintController::class, 'DisplayReceivedComplaints']);
    Route::get('DisplaySentComplaints', [ComplaintController::class, 'DisplaySentComplaints']);
    Route::post('changeStatus', [ComplaintController::class, 'changeStatus']);
    //---------------------------notification
    Route::post('setToken', [Controller::class, 'setToken']);
    Route::get('getNotifications', [Controller::class, 'getNotifications']);
//________________________BUS SUPERVISOR
    Route::get('busSupervisorName', [BusController::class, 'busSupervisorName']);
    Route::get('getStudents', [BusController::class, 'getStudents']);
    Route::post('startTour', [BusController::class, 'startTour']);
    Route::post('studentBoarded', [BusController::class, 'studentBoarded']);
    Route::post('studentNotBoarded', [BusController::class, 'studentNotBoarded']);
    Route::post('addNote', [BusController::class, 'addNote']);
///_____________________________SUPERVISOR
    Route::get('getBusRout', [PrincipalController::class, 'getBusRout']);
    Route::post('getBusStop', [PrincipalController::class, 'getBusStop']);
    Route::post('storeBusSupervisor', [PrincipalController::class, 'storeBusSupervisor']);
    Route::post('storeBus', [PrincipalController::class, 'storeBus']);
    Route::post('storeBusStop', [PrincipalController::class, 'storeBusStop']);
    Route::post('addAdvertisement', [PrincipalController::class, 'addAdvertisement']);
    Route::get('finalizeGrading', [PrincipalController::class, 'finalizeGrading']);
    Route::get('getAllChats', [PrincipalController::class, 'getAllChats']);
    Route::post('getMessagesByChatId', [PrincipalController::class, 'getMessagesByChatId']);
    Route::post('getComplaint', [ComplaintController::class, 'getComplaint']);
});

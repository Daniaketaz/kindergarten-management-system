<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\BusStop;
use App\Models\User;
use App\Traits\NotificationTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusSupervisorController extends Controller
{
    use NotificationTrait;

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
                "   {$request->input('time')} في الساعة ،  {$request->input('date')}  {$request->input('body')} بتاريخ"
            );
//          echo "   {$request->input('time')} في الساعة ،  {$request->input('date')}  {$request->input('body')} بتاريخ";
            return response()->json(['message' => 'Advertisement created and notifications sent successfully'], 201);
        } else
            return response()->json(['message' => 'Advertisement could not be sent because there are not any student']);
    }
}

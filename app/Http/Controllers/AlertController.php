<?php

namespace App\Http\Controllers;
use App\Models\Alert;
use App\Models\CarCam;
use App\Models\Watcher;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class AlertController extends Controller
{
    public function AlertList(){
        return view('AlertList');
    }

    public function Alert($alertId){

        $alerts = DB::table('alerts')->where('id', $alertId)->first();
        return view('Alerts', compact('alerts'));
    }


    public function getAlert()
    {
        $alerts = DB::table('alerts')
            ->join('car_cams', 'alerts.car_cam_id', '=', 'car_cams.id')
            ->join('users', 'car_cams.user_id', '=', 'users.id')
            ->select('alerts.id as alertId','alerts.created_at as alert_created_at', 'car_cams.*', 'users.*')
            ->get();
        // Do something with the retrieved data
        // For example, you can pass it to a view for rendering

        return view('AlertList', compact('alerts'));
    }

    public function getLocation($id)
    {
        $alert = Alert::find($id);
        $alert = DB::table('alerts')->where('id', $id)->first();
        return view('Alerts',compact('alert'));
        // if ($alert) {
        //     $location = [
        //         'lat' => $alert->lat,
        //         'long' => $alert->long,
        //     ];
        //     return response()->json($location);
        // } else {
        //     return response()->json(['error' => 'Alert not found.'], 404);
        // }
    }



}

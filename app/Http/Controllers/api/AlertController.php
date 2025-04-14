<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\CarCam;
use App\Models\Watcher;
use Illuminate\Http\Request;

class AlertController extends \Illuminate\Routing\Controller
{

    public function index(){
        $alert = Alert::get();
        return response($alert , 200 ,["Ok"]);
    }
    public function insertData(Request $request)
    {
        $lat = $request->input('lat');
        $long = $request->input('long');
        $carCamId = $request->input('car_cam_id');

        // Create a new alert instance
        $alert = new Alert();
        $alert->lat = $lat;
        $alert->long = $long;
        $alert->car_cam_id = $carCamId;
        $alert->save();

        return response()->json(['message' => 'Data inserted successfully'], 200);
    }
}

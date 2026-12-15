<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function AlertList(){
        return view('AlertList');
    }

    public function Alert(){
        return view('Alerts');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CarCam;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CarCamController extends Controller
{
    public function AddCar(Request $request, $id)
    {
        // Assuming you have a form to capture car details, retrieve the validated data from the form submission
        $validatedData = $request->validate([
            'car_cams_ip' => 'required',
            'car_number' => 'required',
            'color' => 'required',
            'type' => 'required',
        ]);

        // Insert the car details into the database using the DB facade
        DB::table('car_cams')->insert([
            'user_id' => $id,
            'car_cams_ip' => $validatedData['car_cams_ip'],
            'car_number' => $validatedData['car_number'],
            'color' => $validatedData['color'],
            'type' => $validatedData['type'],
        ]);

        // Redirect back to the user profile or any other appropriate page
        return redirect('/CarList')->with('success', 'Car added successfully.');
    }




}

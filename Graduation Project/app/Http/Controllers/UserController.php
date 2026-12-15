<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\CarCam;
use Illuminate\Http\Request;
use App\Models\RelativePhone;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;




class UserController extends Controller
{
    public function AddUser(Request $request)
    {


    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'number_building' => 'required|numeric',
        'street' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'phone' => 'required|string|max:11',
        'car_cams_ip' => 'required|string|max:255',
        'car_number' => 'required|string|max:255',
        'color' => 'required|string|max:255',
        'type' => 'required|string|max:255',
    ]);


    // Insert into the users table
    $user = new User();
    $user->name = $validatedData['name'];
    $user->email = $validatedData['email'];
    $user->password = bcrypt($validatedData['password']);
    $user->number_building = $validatedData['number_building'];
    $user->street = $validatedData['street'];
    $user->city = $validatedData['city'];
    $user->save();
    $user_id = $user->id;

    // Insert into the relative_phones table
    $relative_phone = new RelativePhone();
    $relative_phone->phone = $validatedData['phone'];
    $relative_phone->user_id = $user->id;
    $relative_phone->save();
    try {
        // Insert into the car_cams table
        $car_cam = new CarCam();
        $car_cam->car_cams_ip = $validatedData['car_cams_ip'];
        $car_cam->car_number = $validatedData['car_number'];
        $car_cam->color = $validatedData['color'];
        $car_cam->type = $validatedData['type'];
        $car_cam->user_id = $user->id;
        $car_cam->save();

        return redirect('/UserList')->with('success', 'User created successfully!');
    } catch (QueryException $exception) {
        $errorMessage = $exception->getMessage();
    
        if (strpos($errorMessage, 'Duplicate entry') !== false) {
            $customErrorMessage = 'The car IP address has already been taken.';
            $validator = Validator::make(['error'], []);
            $validator->errors()->add('car_cams_ip', $customErrorMessage);
    
            return Redirect::back()
                ->withErrors($validator)
                ->withInput();
        } else {
            throw $exception;
        }
    }
}


    public function UserList(){

        // return User::all();
        $users = DB::table('users')->get();
        // $users = User::all();

        return view('UserList',['users' => $users]);
    }
    
    public function UserEdit($id){

        $user = DB::table('users')->where('id', $id)->first();
        return view('UserEdit',compact('user'));
        
    }
    public function UserUpdate(Request $request , $id){
        DB::table('users')->where('id',$id)->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'number_building'=>$request->number_building,
            'street'=>$request->street,
            'city'=>$request->city,
            'updated_at' => now(),
        ]);
        return redirect('/UserList')->with('success', 'User Updated successfully!');
    }
    public function delete_user($id){
        DB::table('users')->where('id',$id)->delete();
        return redirect('/UserList')->with('success', 'User Deleted Successfully!');
    }

    public function CarList( $id)
    {
        $user = User::with('CarCam')->where('id',$id)->find( $id);

        return view('CarList', compact('user'));
    }
    public function AddCar(Request $request,$id){  
        $validatedData = $request->validate([    
            'car_cams_ip' => 'required|string|max:255',
            'car_number' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'type' => 'required|string|max:255',
        ]); 
        $car_cam = new CarCam();
        $car_cam->car_cams_ip = $validatedData['car_cams_ip'];
        $car_cam->car_number = $validatedData['car_number'];
        $car_cam->color = $validatedData['color'];
        $car_cam->type = $validatedData['type'];
        $car_cam->user_id = $id->id;
        $car_cam->save();   
        return view('AddCar');
    }

}

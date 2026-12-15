<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Watcher;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class AdminController extends Controller
{
    public function registerAdmin(Request $request)
    {

        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|unique:admins|email|max:255',
            'password' => 'required|min:8',
        ]);

        DB::table('admins')->insert([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect("home")->withSuccess('Add Admin Successfully');
    }





    public function validate_login(Request $request)
    {

        $request->validate([
            'email' => 'required',
            'password' => 'required|min:8',
        ]);

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return redirect('home')->withSuccess('Signed In');
        }

        return Redirect::back()
            ->withInput()
            ->withErrors(
                [
                    'email' => 'Wrong Email',
                    'password' => 'Wrong Password',
                ],
            );

    }
    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('home');
    }


    public function login(Request $request)
    {
        $request->validate([
            'user_type' => 'required',
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        $credentials = $request->only('email', 'password');
        $userType = $request->input('user_type');
    
        $user = null;
        if ($userType == 'admin') {
            $user = Admin::where('email', $credentials['email'])->first();
        } else if ($userType == 'watcher') {
            $user = Watcher::where('email', $credentials['email'])->first();
        }
    
        if (!$user) {
            return redirect()->back()->withErrors(['email' => 'Invalid login credentials']);
        }
    
        if (Auth::guard($userType)->attempt($credentials)) {
            return redirect()->route('home');
        }
    
        return redirect()->back()->withErrors(['email' => 'Invalid login credentials']);
    }
    
}

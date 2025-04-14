<?php

namespace App\Http\Controllers;

use App\Models\Watcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class WatcherController extends Controller
{
    public function add_watcher(Request $request)
    {
        DB::table('watchers')->insert([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);
        return redirect('/WatcherList')->with('success', 'Watcher created successfully.');
    }

    public function WatcherList(){

        // return User::all();
        $watchers = DB::table('watchers')->get();
        // $users = User::all();

        return view('WatcherList',['watchers' => $watchers]);
    }

    public function WatcherEdit($id){

        $watcher = DB::table('watchers')->where('id', $id)->first();
        return view('WatcherEdit',compact('watcher'));
        
    }
    public function WatcherUpdate(Request $request , $id){
        DB::table('watchers')->where('id',$id)->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'updated_at' => now(),
        ]);
        return redirect('/WatcherList')->with('success', 'User Updated successfully!');
    }
    public function delete_watcher($id){
        DB::table('watchers')->where('id',$id)->delete();
        return redirect('/WatcherList')->with('success', 'Watcher Deleted Successfully!');
    }


}

<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CarCamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WatcherController;
use App\Models\User;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/AlertList', function () {
    return view('AlertList');
})->name('AlertList');


Route::get('/Alerts', function () {
    return view('Alerts');
})->name('Alerts');


Route::get('/WatcherList', function () {
    return view('WatcherList');
})->name('WatcherList');


Route::get('/CarList', function () {
    return view('CarList');
})->name('CarList');


Route::get('/AddUser', function () {
    return view('AddUser');
})->name('AddUser');



Route::get('/UserList', function () {
    return view('UserList');
})->name('UserList');


Route::get('/UserEdit', function () {
    return view('UserEdit');
})->name('UserEdit');


Route::get('/AddCar', function () {
    return view('AddCar');
})->name('AddCar');



Route::controller(UserController::class)->group(function(){

Route::post('AddUser','AddUser')->name('AddUser');
Route::get('UserList','UserList')->name('UserList');
Route::get('UserEdit/{id}','UserEdit')->name('UserEdit');
Route::put('UserUpdate/{id}','UserUpdate')->name('UserUpdate');
Route::get('delete_user/{id}','delete_user')->name('delete_user');
Route::get('CarList/{id}','CarList')->name('CarList');
Route::get('AddCar/{id}','AddCar')->name('AddCar');
// Route::get('index','index')->name('index');


});

Route::controller(AdminController::class)->group(function(){

    Route::post('registerAdmin','registerAdmin')->name('admin.store');
    Route::post('login', 'login')->name('login');
    Route::get('logout','logout')->name('logout');

    // Route::get('users','show')->name('users');

    });

Route::controller(WatcherController::class)->group(function(){

    Route::post('add_watcher','add_watcher')->name('add_watcher');
    Route::get('WatcherList','WatcherList')->name('WatcherList');
    Route::get('WatcherEdit/{id}','WatcherEdit')->name('WatcherEdit');
    Route::put('WatcherUpdate/{id}','WatcherUpdate')->name('WatcherUpdate');
    Route::get('delete_watcher/{id}','delete_watcher')->name('delete_watcher');
});

// Route::group(['middleware' => 'auth:watcher'], function () {
//     Route::get('/AlertList', 'AlertController@index')->name('AlertList');
// });

Route::controller(CarCamController::class)->group(function(){

    Route::post('add_car','add_car')->name('add_car');

});

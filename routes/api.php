<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\api\AlertController as ApiAlertController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/AlertList',[ApiAlertController::class,'index']);
Route::post('/alerts', [AlertController::class,'store']);
// Route::get('/AlertList', [AlertController::class, 'showAlert']);


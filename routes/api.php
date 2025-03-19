<?php

use App\Http\Controllers\ApiUserController;
use App\Http\Controllers\Flow\ApiFlowController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/flows',[ApiFlowController::class,'index']);
Route::get('/users',[ApiUserController::class,'index']);

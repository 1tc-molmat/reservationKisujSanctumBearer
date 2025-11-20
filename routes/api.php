<?php

use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//Nyilvános végpontok (nem igényelnek hitelesítést)
Route::get('/hello', function (Request $request) {
    return response()->json(['message'=>'Hello API']);
});
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);



/*//Authentikáltált végpontok (igényelnek hitelesítést)
Route::middleware('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');
Route::middleware('/reservations',[ReservationController::class, 'index']); // összes foglalás
Route::get('/reservations/{id}',[ReservationController::class, 'show']); // egy foglalás
Route::post('/reservations',[ReservationController::class, 'store']); // egy foglalás rögzítése
Route::put('/reservations/{id}',[ReservationController::class, 'update']); // egy foglalás minden mezőjét módosítom
Route::patch('/reservations/{id}',[ReservationController::class, 'update']); // egy foglalás néhány mezőjét módosítom
Route::delete('/reservations/{id}',[ReservationController::class, 'destroy']); // egy foglalás törlése*/

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',[AuthController::class,'logout']);
   Route::apiResource('reservations', ReservationController::class);

});
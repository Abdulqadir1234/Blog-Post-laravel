<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', function(){
    return ["name"=>"Wiyar", "Channel"=>"Wiyar Tech"];
});

Route::get('api',[studentController::class,'stdApi']);
Route::post('add',[studentController::class,'addapi']);

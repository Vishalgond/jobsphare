<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/first',function (){
    return "Hello, this is my first api";
});

Route::get('/second',function(){
    return response()->json([
        "message"=>"Your api fetched successfully.",
        "status"=>200
    ]);
});


<?php

use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/tasks',[TaskController::class,'store']);
Route::get('/tasks',[TaskController::class,'index']);
Route::patch('/tasks/{task}',[TaskController::class,'update'])->whereNumber('task');
Route::delete('/tasks/{task}',[TaskController::class,'destroy'])->whereNumber('task');

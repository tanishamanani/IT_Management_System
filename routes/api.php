<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\JobController;
use App\Http\Controllers\api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and assigned the "api"
| middleware group. Enjoy building your API!
|
*/


Route::get('/job_data', [JobController::class, 'index']);

Route::get('/career_data', [JobController::class, 'indexCareer']);


Route::delete('/job_delete/{id}',[JobController::class,'destroy']);

Route::delete('/career_delete/{id}',[JobController::class,'destroyCareer']);

Route::post('/jobs/restore/{id}', [JobController::class, 'restore']);
Route::delete('/jobs/force-delete/{id}', [JobController::class, 'forceDelete']);
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ApiController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {

    return $request->user();
});

Route::get('/index', [ApiController::class, 'index']);
Route::post('/addemp', [ApiController::class, 'addemployee']);
Route::post('/addcust', [ApiController::class, 'addcustomer']);
Route::get('/employees', [ApiController::class, 'getemployees']);
Route::get('/customers', [ApiController::class, 'getcustomersapi']);
Route::post('/addservice', [ApiController::class, 'addserviceapi']);
Route::post('/addvehicle', [ApiController::class, 'addvehicleapi']);

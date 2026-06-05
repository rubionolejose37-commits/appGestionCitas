<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PatientsController;
use App\Http\Controllers\Api\DoctorsController;
use App\Http\Controllers\Api\AppointmentsController;
use App\Http\Controllers\Api\DiagnosesController;
use App\Http\Controllers\Api\TreatmentsController;
use App\Http\Controllers\Api\MedicationsController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('patients', PatientsController::class);
Route::apiResource('doctors', DoctorsController::class);
Route::apiResource('appointments', AppointmentsController::class);
Route::apiResource('diagnoses', DiagnosesController::class);
Route::apiResource('treatments', TreatmentsController::class);
Route::apiResource('medications', MedicationsController::class);
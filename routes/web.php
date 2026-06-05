<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Importa los controladores desde la carpeta Api
use App\Http\Controllers\Api\PatientsController;
use App\Http\Controllers\Api\DoctorsController;
use App\Http\Controllers\Api\AppointmentsController;
use App\Http\Controllers\Api\DiagnosesController;
use App\Http\Controllers\Api\TreatmentsController;
use App\Http\Controllers\Api\MedicationsController;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\HomeController;

// Rutas Públicas
Route::get('/', function () { return view('welcome'); });
Auth::routes();

// Rutas de Socialite
Route::get('login/{provider}', [SocialController::class, 'redirectToProvider'])->name('social.login');
Route::get('login/{provider}/callback', [SocialController::class, 'handleProviderCallback']);

// Rutas Protegidas
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Ahora Laravel sabrá que los controladores están en Api\...
    Route::resource('patients', PatientsController::class);
    Route::resource('doctors', DoctorsController::class);
    Route::resource('appointments', AppointmentsController::class);
    Route::resource('diagnoses', DiagnosesController::class);
    Route::resource('treatments', TreatmentsController::class);
    Route::resource('medications', MedicationsController::class);
});

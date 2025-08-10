<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// This route will handle the redirect after login
Route::get('/home', [HomeController::class, 'index'])->name('home');


// Group for routes that require a user to be logged in
Route::middleware(['auth'])->group(function () {
    
    // Patient Dashboard Route
    Route::get('/patient/dashboard', [PatientDashboardController::class, 'index'])
        ->name('patient.dashboard');

    // Doctor Dashboard Route
    Route::get('/doctor/dashboard', [DoctorDashboardController::class, 'index'])
        ->name('doctor.dashboard');

    // Add this new route for viewing a specific patient's records
    Route::get('/doctor/patient/{patient}', [DoctorDashboardController::class, 'showPatientRecords'])
        ->name('doctor.patient.records');
        // Add this new route for storing a new record
Route::post('/doctor/patient/{patient}/records', [DoctorDashboardController::class, 'storePatientRecord'])
    ->name('doctor.patient.records.store');
});
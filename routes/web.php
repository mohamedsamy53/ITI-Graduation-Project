<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/jobs', [JobController::class, 'index']);
Route::get('/jobs/create', [JobController::class, 'create']);
Route::post('/jobs', [JobController::class, 'store']);

Route::get('/jobs/{id}', [JobController::class, 'show']);

Route::post('/jobs/{jobId}/apply', [JobApplicationController::class, 'store']);
Route::delete('/jobs/{jobId}/cancel', [JobApplicationController::class, 'cancel']);
Route::get('/my-applications', [JobApplicationController::class, 'index']); 

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); 
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);
Route::post('/chatbot', [ChatbotController::class, 'chat'])
    ->middleware('auth'); 

Route::middleware('auth')->group(function () {

    Route::get('/profile', [AuthController::class, 'showProfile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

}); 

Route::middleware('admin')->group(function () {
    Route::get('/jobs/{id}/edit', [JobController::class, 'edit']);
    Route::put('/jobs/{id}', [JobController::class, 'update']);
    Route::delete('/jobs/{id}', [JobController::class, 'destroy']);

    Route::get('/admin/candidates', [AdminController::class, 'candidates']);
    Route::get('/admin/applications', [AdminController::class, 'applications']);
});
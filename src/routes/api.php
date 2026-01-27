<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;

Route::post('/login', [AuthController::class, 'login']); // API login

// Endpoint do pobrania zalogowanego użytkownika
Route::middleware('auth:sanctum')->get('/user', function() {
    return auth()->user();
});

// Endpointy chronione rolami
Route::middleware(['auth:sanctum','role:admin'])->get('/admin/dashboard', [DashboardController::class,'admin']);
Route::middleware(['auth:sanctum','role:teacher'])->get('/teacher/dashboard', [DashboardController::class,'teacher']);
Route::middleware(['auth:sanctum','role:student'])->get('/student/dashboard', [DashboardController::class,'student']);

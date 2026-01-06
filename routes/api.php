<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleAssignmentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleController;

// 1. PUBLIC ROUTES
Route::post('/register-company', [AuthController::class, 'registerCompany']);
Route::post('/login', [AuthController::class, 'login']);

// 2. PROTECTED ROUTES (Require Token)
Route::middleware('auth:sanctum')->group(function () {
    
    // Vehicles (CRUD)
    Route::apiResource('vehicles', VehicleController::class);

    // Add Staff (Admin/Driver/Mechanic)
    Route::post('/users', [AuthController::class, 'addUser']);
    // ✅ NEW: Fetch ONLY Drivers for the Dropdown
    Route::get('/drivers', [UserController::class, 'drivers']);
    // NEW ROUTE: List Users
    Route::get('/users', [UserController::class, 'index']);
  
    Route::get('/assignments', [VehicleAssignmentController::class, 'index']); // List active assignments
    Route::post('/assignments', [VehicleAssignmentController::class, 'store']); // Create new assignment
    Route::delete('/assignments/{id}', [VehicleAssignmentController::class, 'destroy']); // Unassign
    

    // Logout
    Route::post('/logout', function() {
        auth()->user()->currentAccessToken()->delete();
        return ['message' => 'Logged out'];
    });
});

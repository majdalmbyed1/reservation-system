<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::middleware(['auth:sanctum', 'permission:view users'], 'verified')->get('/user', [UserController::class, 'index']);
Route::middleware(['auth:sanctum', 'role:admin'], 'verified')->post('/user', [UserController::class, 'store']);
Route::middleware(['auth:sanctum', 'role_or_permission:view users|user'], 'verified')->get('/user/{user}', [UserController::class, 'show']);
Route::middleware(['auth:sanctum', 'role:admin|user'], 'verified')->put('/user/{user}', [UserController::class, 'update']);
Route::middleware(['auth:sanctum', 'role:admin|user'], 'verified')->delete('/user/{user}', [UserController::class, 'destroy']);

Route::middleware(['auth:sanctum', 'role:admin'], 'verified')->get('/roles', [RoleController::class, 'showRoles']);
Route::middleware(['auth:sanctum', 'role:admin'], 'verified')->delete('/role/{role}', [RoleController::class, 'deleteRoles']);

Route::middleware(['auth:sanctum', 'role:admin'], 'verified')->get('/permissions', [PermissionController::class, 'showPermissions']);
Route::middleware(['auth:sanctum', 'role:admin'], 'verified')->get('/permissions/{role}', [PermissionController::class, 'showUserPermissions']);
Route::middleware(['auth:sanctum', 'role:admin'], 'verified')->post('/permissions/{role}', [PermissionController::class, 'givePermission']);
Route::middleware(['auth:sanctum', 'role:admin'], 'verified')->delete('/permissions/{role}', [PermissionController::class, 'deletePermissions']);

Route::middleware('auth:sanctum', 'verified')->post('/bookings', [BookingController::class, 'bookingSeats']);
Route::middleware('auth:sanctum', 'verified')->get('/bookings/{id}', [BookingController::class, 'getAvailableSeats']);


require __DIR__ . '/auth.php';

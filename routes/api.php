<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SampleDataController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// Registration and Login Routes
Route::post('/register', [RegisteredUserController::class, 'apiStore']);
Route::post('/login', [AuthenticatedSessionController::class, 'apiStore']);

// Other routes
Route::get('/categories', [CategoryController::class, 'apishow']);
Route::get('/categories/{id}', [CategoryController::class, 'apiShowById']);

Route::get('/profits', [SampleDataController::class, 'profits'])->name('profits');
Route::get('/users', [SampleDataController::class, 'getUsers']);
Route::put('/user/{id}', [RegisteredUserController::class, 'update']);
Route::get('/user/{id}', [RegisteredUserController::class, 'getUser']);

// Password reset routes
Route::post('/forgot_password', [PasswordResetLinkController::class, 'apiStore']);
Route::post('/verify-token', [AuthenticatedSessionController::class, 'apiVerifyToken']);
Route::post('/verify_token', [AuthenticatedSessionController::class,'apiVerifyToken']);
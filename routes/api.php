<?php
use Illuminate\Http\Request;
use App\Http\Controllers\TokenAuthenticationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::middleware('guest')->post('/login', [TokenAuthenticationController::class, 'store']);
Route::get('/user', [TokenAuthenticationController::class, 'user'])->middleware('auth:sanctum');
Route::post('/logout', [TokenAuthenticationController::class, 'destroy'])->middleware('auth:sanctum');

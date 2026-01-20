<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/login', [LoginController::class, 'showForm']); 
Route::post('/login', [LoginController::class, 'login']); 

Route::get('/admin', [AdminController::class, 'index'])->middleware(CheckAdmin::class); 
Route::get('/perfil', [UserController::class, 'show']);



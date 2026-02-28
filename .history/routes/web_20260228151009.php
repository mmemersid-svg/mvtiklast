<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::middleware("auth")->group(function(){
    Route::resource('genre', GenreController::class);
});
Route::get("/login", [App\Http\Controllers\AuthController::class, "login"])->name("login")
Route::resource("genre", GenreController::class);

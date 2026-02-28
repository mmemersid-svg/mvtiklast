<?php

use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::middleware("auth")->group(function(){
    Route::resource('genre', UserController::class);
})
Route::resource("genre", GenreController::class);

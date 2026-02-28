<?php

use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::middleware("auth")->group(function(){
    Route::res
})
Route::resource("genre", GenreController::class);

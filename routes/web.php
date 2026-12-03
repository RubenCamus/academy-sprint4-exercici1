<?php

use App\Http\Controllers\FilamentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/filaments', function () {
    return view('filaments.index');
}) ;
Route::post('/filaments/create', [FilamentController::class, 'store'])->name('filaments.create');

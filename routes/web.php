<?php

use App\Http\Controllers\FilamentController;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'dashboard.welcome');
Route::livewire('/filaments', 'dashboard.filaments');

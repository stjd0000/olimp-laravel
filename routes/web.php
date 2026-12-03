<?php

use App\Http\Controllers\GodController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/gods');

Route::resource('gods', GodController::class);

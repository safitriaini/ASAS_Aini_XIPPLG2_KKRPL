<?php

use App\Http\Controllers\JurusanController;

Route::get('/', [JurusanController::class, 'dashboard']);
Route::get('/data-guru', [JurusanController::class, 'dataGuru']);
Route::get('/about', [JurusanController::class, 'about']);
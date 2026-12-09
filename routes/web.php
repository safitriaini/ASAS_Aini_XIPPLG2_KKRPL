<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;

Route::get('/', [JurusanController::class, 'dashboard'])->name('dashboard');
Route::get('/dashboard', [JurusanController::class, 'dashboard'])->name('dashboard');

Route::get('/data-guru', [JurusanController::class, 'dataGuru'])->name('data-guru');
Route::post('/data-guru', [JurusanController::class, 'storeGuru'])->name('data-guru.store');
Route::put('/data-guru/{id}', [JurusanController::class, 'updateGuru'])->name('data-guru.update');
Route::delete('/data-guru/{id}', [JurusanController::class, 'destroyGuru'])->name('data-guru.destroy');

Route::get('/about', [JurusanController::class, 'about'])->name('about');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login-proses', function (Request $request) {
    $role = strtolower(trim((string) $request->role));

    session([
        'username'  => $request->username,
        'role'      => $role !== '' ? $role : 'public',
        'logged_in' => true,
    ]);

    return redirect()->route('dashboard');
})->name('login.proses');

Route::get('/logout', function () {
    session()->flush();
    return redirect()->route('login');
})->name('logout');
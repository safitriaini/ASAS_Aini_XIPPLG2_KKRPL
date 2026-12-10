<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;

$isAdminSession = function (): bool {
    return session('logged_in') === true
        && strtolower(trim((string) session('role'))) === 'admin';
};

// Siswa & public langsung bisa masuk tanpa login
Route::get('/', function () {
    return app()->call([app(JurusanController::class), 'dashboard']);
})->name('home');

Route::get('/dashboard', function () {
    return app()->call([app(JurusanController::class), 'dashboard']);
})->name('dashboard');

Route::get('/data-guru', function () {
    return app()->call([app(JurusanController::class), 'dataGuru']);
})->name('data-guru');

Route::get('/about', function () {
    return app()->call([app(JurusanController::class), 'about']);
})->name('about');

// Aksi kelola data guru (tambah, edit, hapus) khusus admin yang sudah login
Route::post('/data-guru', function () use ($isAdminSession) {
    if (! $isAdminSession()) {
        return redirect()->route('login')->with('error', 'Khusus admin. Silakan login terlebih dahulu.');
    }

    return app()->call([app(JurusanController::class), 'storeGuru']);
})->name('data-guru.store');

Route::put('/data-guru/{id}', function ($id) use ($isAdminSession) {
    if (! $isAdminSession()) {
        return redirect()->route('login')->with('error', 'Khusus admin. Silakan login terlebih dahulu.');
    }

    return app()->call([app(JurusanController::class), 'updateGuru'], ['id' => $id]);
})->name('data-guru.update');

Route::delete('/data-guru/{id}', function ($id) use ($isAdminSession) {
    if (! $isAdminSession()) {
        return redirect()->route('login')->with('error', 'Khusus admin. Silakan login terlebih dahulu.');
    }

    return app()->call([app(JurusanController::class), 'destroyGuru'], ['id' => $id]);
})->name('data-guru.destroy');

// Halaman login khusus admin (selalu tampilkan halaman login agar bisa masuk/ganti akun)
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login-proses', function (Request $request) {
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $adminUser = 'admin';
    $adminPass = 'admin123';

    if ($request->username === $adminUser && $request->password === $adminPass) {
        session([
            'username'  => $request->username,
            'role'      => 'admin',
            'logged_in' => true,
        ]);

        return redirect()->route('dashboard');
    }

    return back()
        ->withInput($request->only('username'))
        ->with('error', 'Username atau password admin salah.');
})->name('login.proses');

Route::get('/logout', function () {
    session()->flush();
    return redirect()->route('dashboard');
})->name('logout');
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\DashboardController;

$isAdminSession = function (): bool {
    return session('logged_in') === true
        && strtolower(trim((string) session('role'))) === 'admin';
};

$guardAdmin = function () use ($isAdminSession) {
    if (! $isAdminSession()) {
        return redirect()->route('login')->with('error', 'Khusus admin. Silakan login terlebih dahulu.');
    }

    return null;
};

// Siswa & public langsung bisa masuk tanpa login
Route::get('/', function () {
    return app()->call([app(DashboardController::class), 'index']);
})->name('home');

Route::get('/dashboard', function () {
    return app()->call([app(DashboardController::class), 'index']);
})->name('dashboard');

Route::post('/dashboard/lab', function (Request $request) use ($guardAdmin) {
    if ($response = $guardAdmin()) {
        return $response;
    }

    return app()->call([app(DashboardController::class), 'storeLab'], ['request' => $request]);
})->name('dashboard.lab.store');

Route::put('/dashboard/lab/{index}', function (Request $request, int $index) use ($guardAdmin) {
    if ($response = $guardAdmin()) {
        return $response;
    }

    return app()->call([app(DashboardController::class), 'updateLab'], ['request' => $request, 'index' => $index]);
})->name('dashboard.lab.update');

Route::delete('/dashboard/lab/{index}', function (int $index) use ($guardAdmin) {
    if ($response = $guardAdmin()) {
        return $response;
    }

    return app()->call([app(DashboardController::class), 'destroyLab'], ['index' => $index]);
})->name('dashboard.lab.destroy');

Route::get('/data-guru', function (Request $request) {
    return app()->call([app(GuruController::class), 'index'], ['request' => $request]);
})->name('data-guru');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::post('/about/foto', function (Request $request) use ($guardAdmin) {
    if ($response = $guardAdmin()) {
        return $response;
    }

    return app()->call([app(AboutController::class), 'updateFoto'], ['request' => $request]);
})->name('about.foto.update');

// Aksi kelola data guru (tambah, edit, hapus) khusus admin yang sudah login
Route::post('/data-guru', function (Request $request) use ($guardAdmin) {
    if ($response = $guardAdmin()) {
        return $response;
    }

    return app()->call([app(GuruController::class), 'store'], ['request' => $request]);
})->name('data-guru.store');

Route::put('/data-guru/{id}', function (Request $request, $id) use ($guardAdmin) {
    if ($response = $guardAdmin()) {
        return $response;
    }

    return app()->call([app(GuruController::class), 'update'], ['request' => $request, 'id' => $id]);
})->name('data-guru.update');

Route::delete('/data-guru/{id}', function ($id) use ($guardAdmin) {
    if ($response = $guardAdmin()) {
        return $response;
    }

    return app()->call([app(GuruController::class), 'destroy'], ['id' => $id]);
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
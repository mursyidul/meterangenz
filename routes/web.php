<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Http\Controllers\Tampilan\DashboardController;
use App\Http\Controllers\Tampilan\IncomeController;

// Debugging route tetap ada untuk pengecekan
Route::get('/debug-auth', function () {
    return response()->json([
        'auth' => auth()->check(),
        'user' => auth()->user(),
        'session_id' => session()->getId(),
    ]);
});

/*
|--------------------------------------------------------------------------
| BRIDGE LOGIN (SPA → SESSION)
|--------------------------------------------------------------------------
*/
// web.php
Route::post('/bridge-login', function (Illuminate\Http\Request $request) {
    $user = \App\Models\User::find($request->user['id']);

    if ($user) {
        // PAKSA login ke guard WEB agar tercipta SESSION (bukan JWT)
        Auth::guard('web')->login($user);

        // WAJIB: Simpan session ke browser
        $request->session()->regenerate();
        $request->session()->save(); 

        return response()->json(['status' => 'ok']);
    }

    return response()->json(['status' => 'error'], 401);
});

// Pastikan route dashboard dibungkus middleware 'web' dan 'auth'
Route::middleware(['auth:web'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/income', [IncomeController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| PROTECTED WEB ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Menggunakan middleware role_web yang sudah Anda buat
    Route::middleware('role_web:5,2,4')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/income', [IncomeController::class, 'index']);
    });
});

/*
|--------------------------------------------------------------------------
| LOGIN PAGE & LOGOUT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return Auth::check() ? redirect('/dashboard') : view('login.login');
});

Route::get('/login', function () {
    return Auth::check() ? redirect('/dashboard') : view('login.login');
})->name('login');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
});
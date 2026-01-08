<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\Admin\AdminuserController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Admin\PemasukanController as AdminPemasukanController;
use App\Http\Controllers\Admin\PengeluaranController as AdminPengeluaranController;
use App\Http\Controllers\Admin\TagihanController as AdminTagihanController;
use App\Http\Controllers\Pakrt\PakrtSettingController;
use App\Http\Controllers\Pakrt\PakrtKegiatanController;
use App\Http\Controllers\Pakrt\PakrtPemasukanController;
use App\Http\Controllers\Pakrt\PakrtPengeluaranController;
use App\Http\Controllers\Pakrt\PakrtTagihanController;
use App\Http\Controllers\Pakrt\PakrtUserController;
use App\Http\Controllers\Staff\StaffKegiatanController;
use App\Http\Controllers\Staff\StaffSettingController;
use App\Http\Controllers\Staff\StaffPemasukanController;
use App\Http\Controllers\Staff\StaffPengeluaranController;
use App\Http\Controllers\Staff\StaffTagihanController;
use App\Http\Controllers\Bumdes\BumdesKegiatanController;
use App\Http\Controllers\Bumdes\BumdesSettingController;
use App\Http\Controllers\Bumdes\BumdesPemasukanController;
use App\Http\Controllers\Bumdes\BumdesPengeluaranController;
use App\Http\Controllers\Bumdes\BumdesKasController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Proteksi semua route di bawah ini dengan JWT:
Route::middleware(['jwt.auth'])->group(function () {
    Route::get('/me',       [AuthController::class, 'me']);
    Route::post('/logout',  [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    
    // Route khusus role tertentu (1=admin, 2=pakrt, 3=staff, 4=warga)

    Route::middleware('role:1')->group(function () {
        Route::prefix('admins')->group(function () {
            // Route::post('/users', [AdminuserController::class, 'store']);   // Create
            // Route::put('/users/{id}', [AdminuserController::class, 'update']); // Update
            Route::get('users', [AdminuserController::class, 'index']);
            Route::get('kegiatan', [AdminKegiatanController::class, 'index']);
            Route::get('setting', [AdminSettingController::class, 'index']);
            Route::get('pemasukan', [AdminPemasukanController::class, 'index']);
            Route::get('pengeluaran', [AdminPengeluaranController::class, 'index']);
            Route::get('tagihan', [AdminTagihanController::class, 'index']);
            // Route::apiResource('pemasukan', PemasukanController::class);
        });
    });

    Route::middleware('role:2')->group(function () {
        Route::prefix('pakrt')->group(function(){
            Route::apiResource('users', PakrtUserController::class); // /api/admins/users
            Route::apiResource('kegiatan', PakrtKegiatanController::class); 
            Route::apiResource('setting', PakrtSettingController::class); 
            Route::get('pemasukan', [PakrtPemasukanController::class, 'index']);
            Route::put('/pemasukan/{id}/approve', [PakrtPemasukanController::class, 'approve']);
            Route::get('pengeluaran', [PakrtPengeluaranController::class, 'index']);
            Route::get('tagihan', [PakrtTagihanController::class, 'index']);
        });
    });

    Route::middleware('role:3')->group(function () {
        Route::prefix('staff')->group(function(){
            Route::get('kegiatan', [StaffKegiatanController::class, 'index']);
            Route::get('setting', [StaffSettingController::class, 'index']);
            Route::apiResource('pemasukan', StaffPemasukanController::class); 
            Route::get('/pemasukan/search', [StaffPemasukanController::class, 'search']);
            Route::get('/pemasukan/pdf', [StaffPemasukanController::class, 'downloadPdf']);
            Route::apiResource('pengeluaran', StaffPengeluaranController::class); 
            Route::get('/pengeluaran/search', [StaffPengeluaranController::class, 'search']);
            Route::get('/pengeluaran/pdf', [StaffPengeluaranController::class, 'downloadPdf']);
            Route::get('/tagihan/norumah', [StaffTagihanController::class, 'norumah']);
            Route::get('/tagihan/detail_norumah/{id_user}', [StaffTagihanController::class, 'detail_norumah']);
            Route::apiResource('tagihan', StaffTagihanController::class); 
        });
    });

    Route::middleware('role:4')->group(function () {
        Route::get('/warga-only', function () {
            return response()->json(['message' => 'Halo Warga!']);
        });
    });

    Route::middleware('role:5')->group(function () {
        Route::prefix('bumdes')->group(function(){
            Route::apiResource('kas', BumdesKasController::class);
            Route::apiResource('kegiatan', BumdesKegiatanController::class);
            Route::apiResource('setting', BumdesSettingController::class);
            Route::apiResource('pemasukan', BumdesPemasukanController::class);
            Route::apiResource('pengeluaran', BumdesPengeluaranController::class);
        });
    });
});

<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\DesaProfile;
use App\Models\Gallery;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\DesaProfileController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| PUBLIC AREA
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', function () {
    $desa = DesaProfile::first();
    $galeris = Gallery::latest()->take(6)->get();
    return view('public.home', compact('desa', 'galeris'));
});

// Galeri publik (WARGA & UMUM)
Route::get('/galeri', [GalleryController::class, 'publicIndex']);

// Profil desa publik
Route::get('/desa', [DesaProfileController::class, 'show']);

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'warga') {
        return view('dashboard_warga');
    }
    return app(DashboardController::class)->admin();
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| WARGA AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:warga'])->group(function () {

    Route::get('/surat/create', [SuratController::class, 'create']);
    Route::post('/surat', [SuratController::class, 'store']);
    Route::get('/surat', [SuratController::class, 'index']);
    Route::get('/surat/{id}/download', [SuratController::class, 'download']);
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:kepala_desa,sekretaris,kaur'])->prefix('admin')->group(function () {

    // Dashboard admin
    Route::get('/', fn() => view('dashboard_admin'));

    // Surat
    Route::get('/surat', [SuratController::class, 'adminIndex']);
    Route::post('/surat/{id}/status', [SuratController::class, 'updateStatus']);

    // Profil desa
    Route::get('/desa', [DesaProfileController::class, 'edit']);
    Route::post('/desa', [DesaProfileController::class, 'update']);

    // Warga
    Route::get('/warga', [WargaController::class, 'index']);
    Route::get('/warga/create', [WargaController::class, 'create']);
    Route::post('/warga', [WargaController::class, 'store']);
    Route::get('/warga/{id}/edit', [WargaController::class, 'edit']);
    Route::post('/warga/{id}', [WargaController::class, 'update']);
    Route::post('/warga/{id}/delete', [WargaController::class, 'destroy']);

    // GALERI ADMIN
    Route::get('/galeri', [GalleryController::class, 'adminIndex']);
    Route::get('/galeri/create', [GalleryController::class, 'create']);
    Route::post('/galeri', [GalleryController::class, 'store']);
    Route::post('/galeri/{id}/update', [GalleryController::class, 'update']);
    Route::post('/galeri/{id}/delete', [GalleryController::class, 'destroy']);
});

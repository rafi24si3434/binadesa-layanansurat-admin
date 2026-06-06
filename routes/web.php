<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerkasPersyaratanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PermohonanSuratController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WargaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RiwayatStatusSuratController;

/*
|--------------------------------------------------------------------------
| Redirect Root
|--------------------------------------------------------------------------
*/
Route::redirect('/', '/login');

/*
|--------------------------------------------------------------------------
| GUEST (BELUM LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('guest.only')->group(function () {

    Route::get('/login', [AuthController::class, 'loginForm'])
        ->name('login.form');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'registerForm'])
        ->name('register.form');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('checkLogin')->group(function () {

    /*
    | DASHBOARD
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    | USER
    */
    Route::resource('user', UserController::class);
    Route::get('/user/check-email', [UserController::class, 'checkEmail'])
        ->name('user.checkEmail');

    /*
    | PROFIL
    */
    Route::get('/profil', [UserController::class, 'profil'])
        ->name('user.profil');

    Route::post('/profil/update', [UserController::class, 'updateProfil'])
        ->name('user.updateProfil');

    /*
    | WARGA
    */
    Route::resource('warga', WargaController::class);
    Route::get('/warga/check-ktp', [WargaController::class, 'checkKTP'])
        ->name('warga.checkKTP');
    Route::get('/warga/check-email', [WargaController::class, 'checkEmail'])
        ->name('warga.checkEmail');

    /*
    | JENIS SURAT
    */
    Route::resource('jenis-surat', JenisSuratController::class);

    /*
    | PERMOHONAN SURAT
    */
    Route::resource('permohonan-surat', PermohonanSuratController::class);

    Route::put(
        '/permohonan-surat/{permohonanSurat}/status',
        [PermohonanSuratController::class, 'updateStatus']
    )->name('permohonan-surat.updateStatus');

    /*
    | BERKAS PERSYARATAN ✅ (INI YANG KURANG)
    */
    Route::resource('berkas', BerkasPersyaratanController::class);



/*
|--------------------------------------------------------------------------
| RIWAYAT STATUS SURAT
|--------------------------------------------------------------------------
*/
Route::resource('riwayat-status', RiwayatStatusSuratController::class);


    /*
    | MEDIA (HAPUS FILE)
    */
    Route::delete('/media/{media}', [MediaController::class, 'destroy'])
        ->name('media.destroy');

    /*
    | LOGOUT
    */
    Route::get('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

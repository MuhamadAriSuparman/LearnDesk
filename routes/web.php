<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Guru\KuisController;
use App\Http\Controllers\Guru\MateriController;
use App\Http\Controllers\Guru\RekapNilaiController;
use App\Http\Controllers\Guru\RombelController;
use App\Http\Controllers\Murid\MuridController;
use Illuminate\Support\Facades\Route;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
})->name('home');


// LOGIN, REGISTER, LOGOUT

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ADMIN: hanya role admin
Route::middleware(['IsLoggedIn:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD DATA MASTER PENGGUNA
    Route::get('/users', [UserController::class, 'index'])
        ->name('admin.users.index');

    // EXPORT EXCEL PENGGUNA
    Route::get('/users/export', [UserController::class, 'export'])
        ->name('admin.users.export');

    Route::get('/users/create', [UserController::class, 'create'])
        ->name('admin.users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->name('admin.users.store');

    Route::get('/users/{id}/edit', [UserController::class, 'edit'])
        ->name('admin.users.edit');

    Route::put('/users/{id}', [UserController::class, 'update'])
        ->name('admin.users.update');

    Route::delete('/users/{id}', [UserController::class, 'destroy'])
        ->name('admin.users.destroy');

});


// GURU: hanya role guru
Route::middleware(['IsLoggedIn:guru'])->prefix('guru')->group(function () {

    // DASHBOARD GURU
    Route::view('/dashboard', 'guru.dashboard')->name('guru.dashboard');

    // IMPORT DATA MURID DARI EXCEL + TAMBAH ROMBEL
    Route::view('/import-murid', 'guru.import-murid')->name('guru.import-murid');

    Route::post('/import-murid', [RombelController::class, 'store'])
        ->name('guru.rombels.store');

    Route::get('/import-murid/template', [RombelController::class, 'template'])
        ->name('guru.import-murid.template');

    Route::delete('/rombel/{id}', [RombelController::class, 'destroy'])
        ->name('guru.rombels.destroy');

    // REKAP NILAI
    Route::get('/rekap-nilai', [RekapNilaiController::class, 'index'])
        ->name('guru.rekap-nilai');

    Route::get('/rekap-nilai/{id}', [RekapNilaiController::class, 'show'])
        ->name('guru.detail-rekap-nilai');

    Route::get('/rekap-nilai/{id}/lengkap', [RekapNilaiController::class, 'lengkap'])
        ->name('guru.data-lengkap-nilai');

    Route::get('/rekap-nilai/{id}/export', [RekapNilaiController::class, 'export'])
        ->name('guru.rekap-nilai.export');

    Route::post('/rekap-nilai/{id}/siswa/{siswa}/notif', [RekapNilaiController::class, 'notif'])
        ->name('guru.rekap-nilai.notif');

    // MATERI (CRUD)
    Route::get('/materi', [MateriController::class, 'index'])
        ->name('guru.materi');

    Route::get('/materi/create', [MateriController::class, 'create'])
        ->name('guru.materi.create');

    Route::post('/materi', [MateriController::class, 'store'])
        ->name('guru.materi.store');

    Route::get('/materi/{id}/edit', [MateriController::class, 'edit'])
        ->name('guru.materi.edit');

    Route::put('/materi/{id}', [MateriController::class, 'update'])
        ->name('guru.materi.update');

    Route::delete('/materi/{id}', [MateriController::class, 'destroy'])
        ->name('guru.materi.destroy');

    // KUIS
    Route::get('/kuis', [KuisController::class, 'index'])
        ->name('guru.kuis');

    Route::get('/kuis/template', [KuisController::class, 'template'])
        ->name('guru.kuis.template');

    Route::post('/kuis', [KuisController::class, 'store'])
        ->name('guru.kuis.store');

    Route::post('/kuis/share', [KuisController::class, 'share'])
        ->name('guru.kuis.share');

    Route::get('/kuis/{rombel}/upload', [KuisController::class, 'upload'])
        ->name('guru.kuis.upload');

    Route::delete('/kuis/{id}', [KuisController::class, 'destroy'])
        ->name('guru.kuis.destroy');

});


// FILE MATERI: guru pemilik atau murid di rombel tujuan
Route::get('/materi/{id}/file', [MuridController::class, 'materiFile'])
    ->middleware('IsLoggedIn:guru,murid')
    ->name('materi.file');


// MURID: hanya role murid
Route::middleware(['IsLoggedIn:murid'])->prefix('murid')->group(function () {

    // MATERI
    Route::get('/materi', [MuridController::class, 'materi'])
        ->name('murid.dashboard');

    Route::get('/materi/{id}', [MuridController::class, 'materiShow'])
        ->name('murid.materi.show');

    // KUIS
    Route::get('/kuis', [MuridController::class, 'kuis'])
        ->name('murid.kuis');

    Route::post('/kuis/buka-link', [MuridController::class, 'bukaLink'])
        ->name('murid.kuis.buka-link');

    Route::get('/kuis/{token}', [MuridController::class, 'tampil'])
        ->name('murid.kuis.pengerjaan');

    Route::post('/kuis/{token}/mulai', [MuridController::class, 'mulai'])
        ->name('murid.kuis.mulai');

    Route::post('/kuis/{token}/pelanggaran', [MuridController::class, 'pelanggaran'])
        ->name('murid.kuis.pelanggaran');

    Route::post('/kuis/{token}/selesai', [MuridController::class, 'selesai'])
        ->name('murid.kuis.selesai');

});

<?php

use App\Http\Controllers\AhassController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CekKpbController;
use App\Http\Controllers\CekKpbDigitalController;
use App\Http\Controllers\Home\AhassDatatableController;
use App\Http\Controllers\Home\HomeController as HomeHomeController;
use App\Http\Controllers\Motor\MotorController as MotorMotorController;
use App\Http\Controllers\File\FileController as FileFileController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\AstraWebcController;
use App\Http\Controllers\RekapKpb\RekapKpbController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/oauth/google', [LoginController::class, 'redirectToProvider'])->name('oauth.google');
    Route::get('/oauth/google/callback', [LoginController::class, 'handleProviderCallback'])->name('oauth.google.callback');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [RekapKpbController::class, 'dashboard'])->name('index');

    Route::prefix('home')->name('home.')->group(function () {
        Route::get('/', [RekapKpbController::class, 'dashboard'])->name('index');
    });
    Route::prefix('ahass')->name('ahass.')->group(function () {
        Route::get('/', [AhassController::class, 'index'])->name('index');
    });
    Route::prefix('motor')->name('motor.')->group(function () {
        Route::get('/', [MotorMotorController::class, 'index'])->name('index');
        Route::post('/store', [MotorMotorController::class, 'store'])->name('store');
        Route::post('/update', [MotorMotorController::class, 'update'])->name('update');
    });
    Route::prefix('rekap-kpb')->name('rekap-kpb.')->group(function () {
        Route::get('/', [RekapKpbController::class, 'index'])->name('index');
        Route::get('/dashboard', [RekapKpbController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard/data', [RekapKpbController::class, 'dashboardData'])->name('dashboard.data');
        Route::get('/dashboard/comparison', [RekapKpbController::class, 'dashboardComparisonData'])->name('dashboard.comparison');
        Route::get('/dashboard/ahass-detail', [RekapKpbController::class, 'dashboardAhassDetail'])->name('dashboard.ahass-detail');
    });
    Route::prefix('cek-kpb')->name('cek-kpb.')->group(function () {
        Route::get('/', [CekKpbController::class, 'index'])->name('index');
        Route::post('/store', [CekKpbController::class, 'store'])->name('store');
        Route::get('/getAllJobs', [CekKpbController::class, 'getProgressJobList'])->name('getAllJobs');
        Route::get('/getProgressJob/{id}', [CekKpbController::class, 'getProgressJob'])->name('getProgressJob');
        Route::get('/getAllLogJobs', [CekKpbController::class, 'getAllLogJobList'])->name('getAllLogJobs');
        Route::get('/showip', function () {
            return request()->header('X-Forwarded-For');
        });
    });
    Route::prefix('cek-kpb-digital')->name('cek-kpb-digital.')->group(function () {
        Route::get('/', [CekKpbDigitalController::class, 'index'])->name('index');
        Route::post('/store', [CekKpbDigitalController::class, 'store'])->name('store');
        Route::get('/getAllLogJobs', [CekKpbDigitalController::class, 'getAllLogJobList'])->name('getAllLogJobs');
    });
    Route::prefix('file')->name('file.')->group(function () {
        Route::get('/', [FileFileController::class, 'index'])->name('index');
    });
    Route::prefix('webc')->name('webc.')->group(function () {
        Route::get('/', [AstraWebcController::class, 'index'])->name('index');
    });
    Route::prefix('datatable')->name('datatable.')->group(function () {
        Route::get('/ahass', [AhassController::class, 'datatable'])->name('ahass');
        Route::get('/motor', [MotorMotorController::class, 'datatable'])->name('motor');
        Route::get('/rekap-kpb', [RekapKpbController::class, 'datatable'])->name('rekap-kpb');
        Route::get('/rekap-kpb/faktur-pajak', [RekapKpbController::class, 'getFakturPajak'])->name('rekap-kpb.faktur-pajak');
        Route::get('/cek-kpb', [CekKpbController::class, 'datatable'])->name('cek-kpb');
        Route::get('/cek-kpb-digital', [CekKpbDigitalController::class, 'datatable'])->name('cek-kpb-digital');
        Route::get('/cek-kpb-digital/duplicates', [CekKpbDigitalController::class, 'getDuplicates'])->name('cek-kpb-digital.duplicates');
        Route::get('/astra-webc', [AstraWebcController::class, 'datatable'])->name('astra-webc');
        Route::get('/astra-webc/duplicates', [AstraWebcController::class, 'getDuplicates'])->name('astra-webc.duplicates');
    });

    Route::prefix('ai')->name('ai.')->group(function () {
        Route::get('/analyze-image', [\App\Http\Controllers\AiController::class, 'index'])->name('analyze-image');
    });
});

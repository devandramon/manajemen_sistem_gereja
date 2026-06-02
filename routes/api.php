<?php
// routes/api.php

use App\Http\Controllers\API;
use Illuminate\Support\Facades\Route;

Route::post('/login', [API\AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [API\AuthController::class, 'logout']);
    Route::get('/me',      [API\AuthController::class, 'me']);

    // ── Master Data ───────────────────────────────────────────
    Route::apiResource('roles',    API\RoleController::class);
    Route::apiResource('users',    API\UserController::class);

    // ── Jemaat ────────────────────────────────────────────────
    Route::apiResource('jemaats',  API\JemaatController::class);

    Route::prefix('jemaats/{jemaat}')->group(function () {
        // Data spiritual per jemaat
        Route::apiResource('baptis',            API\BaptisController::class)->only(['index','store','show','update']);
        Route::apiResource('pengakuan-percaya', API\PengakuanPercayaController::class)->only(['index','store','show','update']);
        // Attestasi per jemaat
        Route::get('attestasi-masuk',  [API\AttestasiMasukController::class, 'byJemaat']);
        Route::get('attestasi-keluar', [API\AttestasiKeluarController::class, 'byJemaat']);
    });

    // ── Keluarga ──────────────────────────────────────────────
    Route::apiResource('keluarga', API\KeluargaController::class);
    Route::post('keluarga/{keluarga}/anggota',         [API\AnggotaKeluargaController::class, 'store']);
    Route::delete('keluarga/{keluarga}/anggota/{jemaat}', [API\AnggotaKeluargaController::class, 'destroy']);

    // ── Attestasi ─────────────────────────────────────────────
    Route::apiResource('attestasi-masuk',  API\AttestasiMasukController::class);
    Route::apiResource('attestasi-keluar', API\AttestasiKeluarController::class);

    // ── Laporan ───────────────────────────────────────────────
    Route::prefix('laporan')->group(function () {

    Route::get('/dashboard', [API\LaporanController::class, 'dashboard']);
    Route::get('/jemaat', [API\LaporanController::class, 'jemaat']);
    Route::get('/keluarga', [API\LaporanController::class, 'keluarga']);
    Route::get('/attestasi-masuk', [API\LaporanController::class,  'attestasiMasuk' ]);
    Route::get('/attestasi-keluar', [API\LaporanController::class, 'attestasiKeluar']);
    });
});
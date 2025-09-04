<?php

use App\Http\Controllers\AnggotaKeluargaController;
use App\Http\Controllers\GdrController;
use App\Http\Controllers\KkController;
use App\Http\Controllers\PddkController;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\PendidikanController;
use App\Http\Controllers\PerkawinanController;
use App\Http\Controllers\RtController;
use App\Http\Controllers\RwController;
use App\Http\Controllers\ShdkController;
use App\Models\Anggota_keluarga;
use App\Models\Kepalakeluarga;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\Route;


    Route::get('/', function () {
        return view('welcome');
});


    Route::get('/dashboard', function () {
        return view('pages.dashboard');
});


// Route::get('/gdr', [GdrController::class, 'index']);
// Route::get('/gdr/create', [GdrController::class, 'create']);
// Route::post('/gdr', [GdrController::class, 'store']);
// Route::get('/gdr/{id}', [GdrController::class, 'edit']);
// Route::put('/gdr/{id}', [GdrController::class, 'update']);
// Route::delete('/gdr/{id}', [GdrController::class, 'destroy']);


Route::resource('/gdr', GdrController::class);
Route::resource('/pekerjaan', PekerjaanController::class);
Route::resource('/pendidikan', PendidikanController::class);
Route::resource('/perkawinan', PerkawinanController::class);
Route::resource('/shdk', ShdkController::class);
Route::resource('/rw', RwController::class);
Route::resource('/rt', RtController::class);
Route::resource('/penduduk', PddkController::class);

Route::resource('/anggotakeluarga', AnggotaKeluargaController::class)->only(['create','store','edit','update','destroy']);
Route::resource('/datakk', KkController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update', 'destroy']);






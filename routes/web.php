<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GelombangController;
use App\Http\Controllers\PendaftaranBootcampController;

route::get('/', function () {return view('welcome');
});

route::resource('gelombang', GelombangController::class);

Route::controller(PendaftaranBootcampController::class)->group(function () {Route::get('/registrasi', [PendaftaranBootcampController::class, 'start'])->name('registrasi.start');
Route::get('/registrasi/step/{step}', [PendaftaranBootcampController::class, 'show'])->whereNumber('step')->name('registrasi.step');
Route::post('/registrasi/step/{step}', [PendaftaranBootcampController::class, 'store'])->whereNumber('step')->name('registrasi.store');
Route::get('/registrasi/sukses', [PendaftaranBootcampController::class, 'success'])->name('registrasi.sukses');

});
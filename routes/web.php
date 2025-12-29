<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\AbsenController;
use App\Http\Controllers\PresenceDetailController;

Route::get('/', function () {
    return redirect()->route('home');
});

//admin
Route::group(['middleware' => 'auth'], function (){
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('presence', PresenceController::class);
Route::delete('presence-detail/{id}', [PresenceDetailController::class, 'destroy'])->name('presence-detail.destroy');
Route::get('presence-detail/export-pdf/{id}', [PresenceController::class, 'exportPdf'])->name('presence-detail.export-pdf');
});

//public
Route::get('absen/{slug}', [AbsenController::class, 'index'])->name('absen.index');
Route::post('absen/save/{id}', [AbsenController::class, 'save'])->name('absen.save');

Auth::routes(['register' => false]);


<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OurServicesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TeamController as AdminTeamController;



use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('authcheck');

Route::get('/', [HomeController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index']);
Route::get('/our-services', [OurServicesController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);


Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel');
Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->name('artikel.detail');


Route::middleware('authcheck')->prefix('admin')->group(function () {

    Route::resource('services', AdminServiceController::class);
    Route::get('/services/export/pdf', [AdminServiceController::class, 'exportPdf'])
    ->name('service.export.pdf');
    Route::resource('teams', AdminTeamController::class);
    Route::get('/teams/export/pdf', [AdminTeamController::class, 'exportPdf'])
    ->name('teams.export.pdf');
    Route::resource('artikel', AdminArtikelController::class);
        Route::get('/artikel/export/pdf', [AdminArtikelController::class, 'exportPdf'])
    ->name('artikel.export.pdf');

});
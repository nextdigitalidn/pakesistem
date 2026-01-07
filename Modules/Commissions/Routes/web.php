<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Modules\Commissions\Http\Controllers\CommissionsController;

Route::middleware('web', 'authh', 'auth', 'SetSessionData', 'language', 'timezone', 'AdminSidebarMenu')->prefix('commissions')->group(function () {
    // -- Main
    Route::resource('/', CommissionsController::class);

    // -- business location
    Route::resource('/business-settings', \Modules\Commissions\Http\Controllers\BusinessLocationController::class);
    Route::get('/reports/service', [\Modules\Commissions\Http\Controllers\ReportController::class, 'serviceJasa']);
    Route::resource('/reports', \Modules\Commissions\Http\Controllers\ReportController::class);
    // -- Installer Controller
    Route::get('/install', [Modules\Commissions\Http\Controllers\InstallController::class, 'index']);
    Route::post('/install', [Modules\Commissions\Http\Controllers\InstallController::class, 'install']);
    Route::get('/install/uninstall', [Modules\Commissions\Http\Controllers\InstallController::class, 'uninstall']);
    Route::get('/install/update', [Modules\Commissions\Http\Controllers\InstallController::class, 'update']);
    Route::get('set-local', []);
});

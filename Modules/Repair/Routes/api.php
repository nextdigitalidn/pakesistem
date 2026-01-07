<?php

use Illuminate\Support\Facades\Route;
use Modules\Repair\Http\Controllers\Api\JobsheetController;

Route::get('jobsheet/show', [JobsheetController::class, 'showJobsheets']);
Route::get('jobsheet/dropdowns', [JobsheetController::class, 'dropdowns']);
Route::get('jobsheet/device-models', [JobsheetController::class, 'getDeviceModelsByBrand']);
Route::get('jobsheet/devices', [JobsheetController::class, 'getDevices']);
Route::get('jobsheet/brands', [JobsheetController::class, 'getBrands']);
Route::post('jobsheet/store', [JobsheetController::class, 'store']);
Route::get('/jobsheet/check-customer', [JobsheetController::class, 'checkCustomer']);

<?php

use Modules\Repair\Http\Controllers\AnalyticsController;
use Modules\Repair\Http\Controllers\JobSheetController;
use Modules\Repair\Http\Controllers\RepairController;
use Modules\Repair\Http\Controllers\RepairSettingsController;
use Modules\Repair\Http\Controllers\RepairStatusController;

Route::get('/repair-status', [Modules\Repair\Http\Controllers\CustomerRepairStatusController::class, 'index'])->name('repair-status');
Route::post('/post-repair-status', [Modules\Repair\Http\Controllers\CustomerRepairStatusController::class, 'postRepairStatus'])->name('post-repair-status');

Route::middleware('web', 'authh', 'auth', 'SetSessionData', 'language', 'timezone', 'AdminSidebarMenu')->prefix('repair')->group(function () {
    Route::get('edit-repair/{id}/status', [Modules\Repair\Http\Controllers\RepairController::class, 'editRepairStatus']);
    Route::post('update-repair-status', [Modules\Repair\Http\Controllers\RepairController::class, 'updateRepairStatus']);
    Route::get('delete-media/{id}', [Modules\Repair\Http\Controllers\RepairController::class, 'deleteMedia']);
    Route::get('print-label/{id}', [Modules\Repair\Http\Controllers\RepairController::class, 'printLabel']);
    Route::get('print-repair/{transaction_id}/customer-copy', [Modules\Repair\Http\Controllers\RepairController::class, 'printCustomerCopy'])->name('repair.customerCopy');
    Route::resource('/repair', RepairController::class)->except(['create', 'edit']);
    Route::resource('/status', RepairStatusController::class)->except('show');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('repair.analytics.index');
    Route::get('/analytics/data', [AnalyticsController::class, 'getAnalyticsData'])->name('repair.analytics.data');

    Route::resource('/repair-settings', RepairSettingsController::class)->only('index', 'store');

    Route::get('/install', [Modules\Repair\Http\Controllers\InstallController::class, 'index']);
    Route::post('/install', [Modules\Repair\Http\Controllers\InstallController::class, 'install']);
    Route::get('/install/uninstall', [Modules\Repair\Http\Controllers\InstallController::class, 'uninstall']);
    Route::get('/install/update', [Modules\Repair\Http\Controllers\InstallController::class, 'update']);

    Route::get('get-device-models', [Modules\Repair\Http\Controllers\DeviceModelController::class, 'getDeviceModels']);
    Route::get('models-repair-checklist', [Modules\Repair\Http\Controllers\DeviceModelController::class, 'getRepairChecklists']);
    Route::resource('device-models', 'Modules\Repair\Http\Controllers\DeviceModelController')->except(['show']);
    Route::resource('dashboard', 'Modules\Repair\Http\Controllers\DashboardController');

    Route::get('job-sheet/invoice', [Modules\Repair\Http\Controllers\JobSheetController::class, 'getCustomersInvoice']);

    Route::post('job-sheet-post-upload-docs', [Modules\Repair\Http\Controllers\JobSheetController::class, 'postUploadDocs']);
    Route::get('job-sheet/{id}/upload-docs', [Modules\Repair\Http\Controllers\JobSheetController::class, 'getUploadDocs']);
    Route::get('job-sheet/print/{id}', [Modules\Repair\Http\Controllers\JobSheetController::class, 'print']);
    Route::get('job-sheet/delete/{id}/image', [Modules\Repair\Http\Controllers\JobSheetController::class, 'deleteJobSheetImage']);
    Route::get('job-sheet/{id}/status', [Modules\Repair\Http\Controllers\JobSheetController::class, 'editStatus']);
    Route::get('job-sheet/{id}/transfer', [Modules\Repair\Http\Controllers\JobSheetController::class, 'transferUnitLocation']);
    Route::put('job-sheet-update/{id}/status', [Modules\Repair\Http\Controllers\JobSheetController::class, 'updateStatus']);
    Route::put('job-sheet-transfer-update/{id}/status', [Modules\Repair\Http\Controllers\JobSheetController::class, 'updateTransferUnit']);
    Route::get('job-sheet/add-parts/{id}', [Modules\Repair\Http\Controllers\JobSheetController::class, 'addParts']);
    Route::post('job-sheet/save-parts/{id}', [Modules\Repair\Http\Controllers\JobSheetController::class, 'saveParts']);
    Route::post('job-sheet/get-part-row', [Modules\Repair\Http\Controllers\JobSheetController::class, 'jobsheetPartRow']);
    Route::get('job-sheet/hm', [Modules\Repair\Http\Controllers\JobSheetController::class, 'testLoopingParse']);
    Route::resource('job-sheet', JobSheetController::class);

});

<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeFileController;
use App\Http\Controllers\ItemController;
use App\Models\Contributor;
use App\Http\Controllers\AttributeController;
use App\Http\Controllers\AttributeValueController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SmsController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::resource('permissions', PermissionController::class);

    Route::resource('roles', RoleController::class);

    Route::resource('users', UserController::class);
    Route::get('users/{user}/password', [UserController::class, 'editPassword'])->name('users.edit-password');
    Route::put('users/{user}/password', [UserController::class, 'updatePassword'])->name('users.update-password');

    // Attribute Routes
    Route::resource('attributes', AttributeController::class);

    // AttributeValue Routes
    Route::resource('attribute-values', AttributeValueController::class);

    // Bill Routes

    Route::get('/bills/payment/{bill?}', [BillController::class, 'paymentPage'])->name('bills.paymentPage');
    Route::post('/bills/payment', [BillController::class, 'processPayment'])->name('bills.processPayment');

    Route::resource('bills', BillController::class);
    Route::post('bills/{bill}/payments', [BillController::class, 'addPayment'])->name('bills.addPayment');

    Route::post('bills/{bill}/add-collection', [BillController::class, 'addCollection'])->name('bills.addCollection');
    Route::get('/bills/{bill}/print', [BillController::class, 'print'])->name('bills.print');
    Route::get('/bills/{bill}/collection/print', [BillController::class, 'printCollection'])->name('bills.printCollection');
    Route::post('/collections/{collection}/edit', [BillController::class, 'editCollection'])->name('collections.edit');
    Route::put('/collections/{collection}', [BillController::class, 'updateCollection'])->name('collections.update');
    Route::post('/collections/cancel-edit', [BillController::class, 'cancelEdit'])->name('collections.cancelEdit');


    Route::get('/reports/collections/export', [ReportController::class, 'exportCollections'])->name('reports.exportCollections');
    Route::get('/reports/collections/print', [ReportController::class, 'printCollections'])->name('reports.printCollections');
    Route::get('/reports/collections', [ReportController::class, 'showCollectionReport'])->name('reports.collections');
    Route::get('/reports/collected/export', [ReportController::class, 'exportCollected'])->name('reports.exportCollected');
    Route::get('/reports/collected/print', [ReportController::class, 'printCollected'])->name('reports.printCollected');
    Route::get('/reports/collected', [ReportController::class, 'showCollectedReport'])->name('reports.collected');
    Route::get('/reports/overdue/export', [ReportController::class, 'exportOverdue'])->name('reports.exportOverdue');
    Route::get('/reports/overdue/print', [ReportController::class, 'printOverdue'])->name('reports.printOverdue');
    Route::get('/reports/overdue', [ReportController::class, 'showOverdueReport'])->name('reports.overdue');
    Route::get('/reports/financial-summary', [ReportController::class, 'showFinancialSummary'])->name('reports.financialSummary');
    Route::get('/reports/financial-list', [ReportController::class, 'showFinancialList'])->name('reports.financialList');
    Route::get('/reports/financial-list/export', [ReportController::class, 'exportFinancialList'])->name('reports.exportFinancialList');
    Route::get('/reports/financial-list/print', [ReportController::class, 'printFinancialList'])->name('reports.printFinancialList');
    Route::get('/reports/all-bills', [ReportController::class, 'allBills'])->name('reports.allBills');
    Route::get('/reports/all-bills/export', [ReportController::class, 'allBillsExport'])->name('reports.allBillsExport');

    Route::get('/send-sms', [SmsController::class, 'send']);

    Route::resource('employees', EmployeeController::class);

    Route::get('/customers/suggestions', [CustomerController::class, 'suggestions'])->name('customers.suggestions');
    Route::resource('customers', CustomerController::class);
    Route::resource('items', ItemController::class);

    // Route for deleting individual employee files
    Route::delete('employee_files/{file}', [EmployeeFileController::class, 'destroy'])->name('employee_files.destroy');

    Route::get('/logs', [App\Http\Controllers\HomeController::class, 'showLogs'])->name('logs.index');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
});

require __DIR__ . '/auth.php';

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

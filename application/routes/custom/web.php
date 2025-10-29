<?php

use App\Http\Controllers\BidPackage;
use App\Http\Controllers\ExpenditureItems;
use App\Http\Controllers\FundingSources;
use App\Http\Controllers\MigrationController;
use App\Http\Controllers\NationalTargetProgram;
use App\Http\Controllers\ProjectManagementController;
use App\Http\Controllers\AnnualCapitalPlanController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::prefix('migration')->controller(MigrationController::class)->group(function () {
    Route::get('run', 'runMigrate');
    Route::get('dump-autoload', 'dumpAutoload');
});

Route::middleware('auth')->group(function() {
    Route::resource('bid-package', BidPackage::class)
        ->name('edit', 'bid.edit')
        ->name('update', 'bid.update')
        ->name('destroy', 'bid.destroy');

    Route::resource('bank-treasury', 'BankTreasury');
    Route::resource('state-treasury', 'StateTreasury');
    Route::resource('project-owner', 'ProjectOwner');
    Route::resource('funding-source', 'FundingSources');
    Route::group(['prefix' => 'funding-source'], function () {
        Route::post('upload-file', [FundingSources::class, 'upload_file']);
    });
    
    Route::resource('project-management', ProjectManagementController::class);
    Route::group(['prefix' => 'project-management'], function () {
        Route::post('upload-file', [ProjectManagementController::class, 'upload_file']);
        Route::get('details/{id}', [ProjectManagementController::class, 'details']);
    });

    Route::resource('roles','RolesController');
    Route::resource('national-target-program', NationalTargetProgram::class);

    Route::resource('expenditure-item', ExpenditureItems::class);
    Route::group(['prefix' => 'expenditure-item'], function () {
        Route::post('upload-file', [ExpenditureItems::class, 'uploadFile'])->name('expenditure.upload');
    });

    /* Registration of annual capital plan */
    Route::prefix('registration-of-annual-capital-plan')->as('registration-of-annual-capital-plan.')->group(function () {
        Route::get('', [AnnualCapitalPlanController::class, 'index'])->name('index');
        Route::get('create', [AnnualCapitalPlanController::class, 'create'])->name('create');
        Route::post('', [AnnualCapitalPlanController::class, 'store'])->name('store');
        Route::get('{id}', [AnnualCapitalPlanController::class, 'show'])->name('show');
        Route::get('{id}/edit', [AnnualCapitalPlanController::class, 'edit'])->name('edit');
        Route::put('{id}', [AnnualCapitalPlanController::class, 'update'])->name('update');
        Route::delete('{id}', [AnnualCapitalPlanController::class, 'destroy'])->name('destroy');
        Route::post('bulk-delete', [AnnualCapitalPlanController::class, 'bulkDelete'])->name('bulkDelete');
    });

    Route::resource('supplier-management', SupplierController::class);
});

Route::group(['prefix' => 'settings'], function () {
    Route::get("/", function() {
        return redirect(url('app/settings/general'));
    });
});

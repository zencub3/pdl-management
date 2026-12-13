
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CpjAuthController;
use App\Http\Controllers\CpjAccountController;
use App\Http\Controllers\PdlController;
use App\Http\Controllers\PdlPrintController;
use App\Http\Controllers\GctaController;
use App\Http\Controllers\GctaReviewController;
use App\Http\Controllers\GctaEstimateController;
use App\Http\Controllers\GctaPrintController;
use App\Http\Controllers\GctaExcelComparisonController;
use App\Http\Controllers\CpjDashboardController;
use App\Http\Controllers\DocumentGenerationController;

use App\Http\Middleware\EnsureCpjApproved;
use App\Http\Middleware\EnsureCpjRole;

// Default Page
Route::get('/', fn () => redirect()->route('cpj.login'));

// CPJ Routes
Route::prefix('cpj')->name('cpj.')->group(function () {

    // Authentication
    Route::get('/login', [CpjAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CpjAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::get('/register', [CpjAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CpjAuthController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');
    Route::post('/logout', [CpjAuthController::class, 'logout'])->name('logout');

    // Approved Accounts Only
    Route::middleware(EnsureCpjApproved::class)->group(function () {

        // Dashboard
        Route::get('/dashboard', CpjDashboardController::class)->name('dashboard');

        // Paralegal Officer
        Route::middleware(EnsureCpjRole::class . ':paralegal')->group(function () {

            // Account Management
            Route::get('/accounts', [CpjAccountController::class, 'index'])->name('accounts.index');
            Route::post('/accounts/{user}/approve', [CpjAccountController::class, 'approve'])->name('accounts.approve');
            Route::post('/accounts/{user}/reject', [CpjAccountController::class, 'reject'])->name('accounts.reject');
            Route::post('/accounts/{user}/suspend', [CpjAccountController::class, 'suspend'])->name('accounts.suspend');

        });

        // Records Officer
        Route::middleware(EnsureCpjRole::class . ':records')->group(function () {

            // PDL Records Management
            Route::resource('pdls', PdlController::class)->except(['destroy']);
            Route::patch('/pdls/{pdl}/archive', [PdlController::class, 'archive'])->name('pdls.archive');

            // Official Document Generator
            Route::get('/documents', [PdlPrintController::class, 'index'])->name('documents.index');
            Route::get('/documents/history', [DocumentGenerationController::class, 'index'])->name('documents.history');
            Route::get('/documents/search', [PdlPrintController::class, 'search'])->middleware('throttle:120,1')->name('documents.search');
            Route::get('/documents/registration/{pdl}', [PdlPrintController::class, 'registration'])->name('documents.registration');
            Route::get('/documents/generate/{pdl}/{type}', [PdlPrintController::class, 'generate'])->name('documents.generate');

            // GCTA Computation Directory
            Route::get('/gcta', [GctaController::class, 'index'])->name('gcta.index');
            Route::get('/gcta/create', [GctaController::class, 'create'])->name('gcta.create');
            Route::post('/gcta', [GctaController::class, 'store'])->name('gcta.store');

            // CPJ Excel Computation Comparison
            Route::get('/gcta/excel-comparison', [GctaExcelComparisonController::class, 'index'])->name('gcta.excel-comparison');
            Route::post('/gcta/excel-comparison', [GctaExcelComparisonController::class, 'calculate'])->name('gcta.excel-comparison.calculate');

            // GCTA Computation Details
            Route::get('/gcta/{computation}', [GctaController::class, 'show'])->whereNumber('computation')->name('gcta.show');
            Route::get('/gcta/{computation}/edit', [GctaController::class, 'edit'])->name('gcta.edit');
            Route::put('/gcta/{computation}', [GctaController::class, 'update'])->name('gcta.update');

            // Time Allowance Records
            Route::post('/gcta/{computation}/allowances', [GctaController::class, 'addAllowance'])->name('gcta.allowances.store');
            Route::delete('/gcta/{computation}/allowances/{allowance}', [GctaController::class, 'removeAllowance'])->name('gcta.allowances.destroy');

            // GCTA Officer Verification
            Route::patch('/gcta/{computation}/allowances/{allowance}/review', [GctaReviewController::class, 'reviewAllowance'])->name('gcta.allowances.review');
            Route::patch('/gcta/{computation}/finalize', [GctaReviewController::class, 'finalize'])->name('gcta.finalize');

            // GCTA Computation Estimator
            Route::get('/gcta/{computation}/estimate', [GctaEstimateController::class, 'show'])->name('gcta.estimate');
            Route::post('/gcta/{computation}/estimate', [GctaEstimateController::class, 'calculate'])->name('gcta.estimate.calculate');

            // GCTA Computation Sheet PDF
            Route::get('/gcta/{computation}/print', [GctaPrintController::class, 'computationSheet'])->name('gcta.print');

        });

    });

});

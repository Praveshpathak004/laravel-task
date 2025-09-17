<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController as ApiCompanyController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\ScopeActiveCompany;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Company routes
Route::middleware('auth:sanctum')->group(function () {
    // Switch active company
    Route::post('/companies/{company}/switch', [ApiCompanyController::class, 'setActive'])->name('api.companies.switch');

    // Get current active company
    Route::get('/active-company', [UserController::class, 'activeCompany']);

    // Apply active company scoping for operations that require active company
    Route::middleware([ScopeActiveCompany::class])->group(function () {
        Route::get('companies', [ApiCompanyController::class, 'index'])->name('api.companies.index');
        Route::get('companies/{company}', [ApiCompanyController::class, 'show'])->name('api.companies.show');
        Route::put('companies/{company}', [ApiCompanyController::class, 'update'])->name('api.companies.update');
        Route::delete('companies/{company}', [ApiCompanyController::class, 'destroy'])->name('api.companies.destroy');
        // Future scoped routes
    });
    // Store is outside to allow creating first company
    Route::post('companies', [ApiCompanyController::class, 'store'])->name('api.companies.store');
});

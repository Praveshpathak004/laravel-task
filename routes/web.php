<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanySwitchController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';




use App\Http\Middleware\ScopeActiveCompany;

Route::middleware(['auth'])->group(function () {
    Route::resource('companies', CompanyController::class);

    // Route to switch active company
    Route::post('/companies/{company}/switch', [CompanyController::class, 'setActive'])->name('companies.switch');

    // Apply middleware to scope active company for future routes
    Route::middleware([ScopeActiveCompany::class])->group(function () {
        // Future routes that require active company scoping can be added here
    });
});

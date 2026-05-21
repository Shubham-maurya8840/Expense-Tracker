<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {

        Route::resource('categories',
        CategoryController::class);

        Route::get('/reports',
        [AdminController::class,'reports'])
        ->name('reports');

    });

    Route::middleware('role:member')->group(function () {

        Route::resource('expenses',
        ExpenseController::class);

    });

    Route::middleware('role:manager')->group(function () {

        Route::get('/manager/claims',
        [ManagerController::class,'index'])
        ->name('manager.claims');

        Route::post('/manager/approve/{id}',
        [ManagerController::class,'approve'])
        ->name('manager.approve');

        Route::post('/manager/reject/{id}',
        [ManagerController::class,'reject'])
        ->name('manager.reject');
    });

});

require __DIR__.'/auth.php';
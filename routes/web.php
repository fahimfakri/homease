<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/tenant/dashboard', function () {
        return view('dashboard', ['roleArea' => 'tenant']);
    })->middleware('role:tenant')->name('tenant.dashboard');

    Route::get('/landlord/dashboard', function () {
        return view('dashboard', ['roleArea' => 'landlord']);
    })->middleware('role:landlord')->name('landlord.dashboard');

    Route::get('/admin/dashboard', function () {
        return view('dashboard', ['roleArea' => 'admin']);
    })->middleware('role:admin')->name('admin.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

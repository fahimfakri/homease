<?php

use App\Http\Controllers\Admin\ListingReportController;
use App\Http\Controllers\Admin\ListingVerificationController;
use App\Http\Controllers\Landlord\PropertyController;
use App\Http\Controllers\Landlord\PropertyImageController;
use App\Http\Controllers\Landlord\RequestsController as LandlordRequestsController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\PropertyController as PublicPropertyController;
use App\Http\Controllers\Tenant\ListingReportController as TenantListingReportController;
use App\Http\Controllers\Tenant\RequestsController as TenantRequestsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPropertyController::class, 'home'])->name('home');

Route::get('/properties', [PublicPropertyController::class, 'index'])->name('properties.index');

Route::get('/properties/{property}', [PublicPropertyController::class, 'show'])
    ->whereNumber('property')
    ->name('properties.show');

// Photos are stored in the database and served through this cached route.
Route::get('/photos/{image}', PhotoController::class)
    ->whereNumber('image')
    ->name('photos.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/properties/{property}/request', [TenantRequestsController::class, 'store'])
        ->whereNumber('property')
        ->middleware('role:tenant')
        ->name('tenant.requests.store');

    Route::post('/properties/{property}/report', [TenantListingReportController::class, 'store'])
        ->whereNumber('property')
        ->name('tenant.reports.store');

    Route::get('/tenant/dashboard', function () {
        return view('dashboard', ['roleArea' => 'tenant']);
    })->middleware('role:tenant')->name('tenant.dashboard');

    Route::get('/landlord/dashboard', function () {
        return view('dashboard', ['roleArea' => 'landlord']);
    })->middleware('role:landlord')->name('landlord.dashboard');

    Route::get('/admin/dashboard', function () {
        return view('dashboard', ['roleArea' => 'admin']);
    })->middleware('role:admin')->name('admin.dashboard');

    Route::middleware('role:landlord')->prefix('landlord')->group(function () {
        Route::resource('properties', PropertyController::class)
            ->except(['show'])
            ->names('landlord.properties');

        Route::delete('/property-images/{image}', [PropertyImageController::class, 'destroy'])
            ->name('landlord.property-images.destroy');

        Route::get('/requests', [LandlordRequestsController::class, 'index'])
            ->name('landlord.requests.index');
        Route::post('/requests/{rentalRequest}/accept', [LandlordRequestsController::class, 'accept'])
            ->name('landlord.requests.accept');
        Route::post('/requests/{rentalRequest}/reject', [LandlordRequestsController::class, 'reject'])
            ->name('landlord.requests.reject');
    });

    Route::middleware('role:tenant')->prefix('tenant')->group(function () {
        Route::get('/requests', [TenantRequestsController::class, 'index'])
            ->name('tenant.requests.index');
        Route::post('/requests/{rentalRequest}/cancel', [TenantRequestsController::class, 'cancel'])
            ->name('tenant.requests.cancel');
    });

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/verifications', [ListingVerificationController::class, 'index'])
            ->name('admin.verifications.index');
        Route::post('/verifications/{property}/approve', [ListingVerificationController::class, 'approve'])
            ->name('admin.verifications.approve');
        Route::post('/verifications/{property}/reject', [ListingVerificationController::class, 'reject'])
            ->name('admin.verifications.reject');

        Route::get('/reports', [ListingReportController::class, 'index'])
            ->name('admin.reports.index');
        Route::post('/reports/{report}/resolve', [ListingReportController::class, 'resolve'])
            ->whereNumber('report')
            ->name('admin.reports.resolve');
        Route::post('/reports/{report}/unverify', [ListingReportController::class, 'unverify'])
            ->whereNumber('report')
            ->name('admin.reports.unverify');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminServicesController;
use App\Http\Middleware\ActiveAdmin;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminCancellationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminRefundsController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminServiceApprovalController;
use App\Http\Controllers\Admin\AdminUsersController;
use App\Http\Controllers\Admin\AdminVendorApplicationController;
use App\Http\Middleware\AdminPageResponse;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/admin/categories', [CategoryController::class, 'index'])
    ->middleware(['auth:sanctum', ActiveAdmin::class])
    ->name('api.admin.categories.index');

Route::post('/admin/categories', [CategoryController::class, 'store'])
    ->middleware(['auth:sanctum', ActiveAdmin::class])
    ->name('api.admin.categories.store');


Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])
    ->middleware(['auth:sanctum', ActiveAdmin::class])
    ->name('api.admin.categories.update');

Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])
    ->middleware(['auth:sanctum', ActiveAdmin::class])
    ->name('api.admin.categories.destroy');

Route::prefix('admin/services')->name('api.admin.services.')
    ->middleware(['auth:sanctum', ActiveAdmin::class])->controller(AdminServicesController::class)->group(function () {
        Route::get('/', 'adminServices')->name('index');
        Route::post('/', 'addServices')->name('store');
        Route::put('/{service}', 'editServices')->name('update');
        Route::put('/{service}/status', 'toggleServices')->name('status');
        Route::delete('/{service}', 'deleteServices')->name('destroy');
    });

Route::prefix('admin')->name('api.admin.')
    ->middleware(['auth:sanctum', ActiveAdmin::class, AdminPageResponse::class])
    ->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard/activity/{type}', [AdminDashboardController::class, 'activity'])
            ->whereIn('type', ['reviews', 'refunds'])->name('dashboard.activity');
        Route::get('wallet', [AdminDashboardController::class, 'wallet'])->name('wallet.index');

        Route::get('users', [AdminUsersController::class, 'index'])->name('users.index');
        Route::put('users/{user}/status', [AdminUsersController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::delete('users/{user}', [AdminUsersController::class, 'destroy'])->name('users.destroy');

        Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->withTrashed()->name('bookings.show');
        Route::delete('bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
        Route::put('booking-settings/deposit', [AdminBookingController::class, 'updateDeposit'])->name('booking-settings.deposit');
        Route::get('cancellations', [AdminCancellationController::class, 'index'])->name('cancellations.index');
        Route::delete('cancellations/{id}', [AdminCancellationController::class, 'destroy'])->name('cancellations.destroy');

        Route::get('messages', [AdminMessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [AdminMessageController::class, 'show'])->name('messages.show');
        Route::patch('messages/{message}', [AdminMessageController::class, 'update'])->name('messages.update');
        Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::put('reviews/{id}', [AdminReviewController::class, 'update'])->name('reviews.update');
        Route::delete('reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');

        Route::get('applications', [AdminVendorApplicationController::class, 'index'])->name('applications.index');
        Route::put('applications/{id}/approve', [AdminVendorApplicationController::class, 'approved'])->name('applications.approved');
        Route::put('applications/{id}/reject', [AdminVendorApplicationController::class, 'rejected'])->name('applications.rejected');
        Route::get('applications/{application}/permit', [AdminVendorApplicationController::class, 'permit'])->name('applications.permit');
        Route::get('refunds', [AdminRefundsController::class, 'index'])->name('refunds.index');
        Route::patch('refunds/{refund}', [AdminRefundsController::class, 'decide'])->name('refunds.decide');
        Route::get('refunds/{refund}/evidence', [AdminRefundsController::class, 'evidence'])->name('refunds.evidence');
        Route::get('service-requests', [AdminServiceApprovalController::class, 'index'])->name('service-requests.index');
        Route::patch('service-requests/{offer}', [AdminServiceApprovalController::class, 'decide'])->name('service-requests.decide');
    });

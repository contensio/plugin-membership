<?php

use Contensio\Membership\Http\Controllers\Admin\ContentAccessController;
use Contensio\Membership\Http\Controllers\Admin\MemberController;
use Contensio\Membership\Http\Controllers\Admin\SettingsController;
use Contensio\Membership\Http\Controllers\Admin\TierController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->name('contensio-membership.')
    ->group(function () {

        // Tiers (plans)
        Route::prefix('membership/plans')->name('tiers.')->group(function () {
            Route::get('/',          [TierController::class, 'index'])->name('index');
            Route::get('/create',    [TierController::class, 'create'])->name('create');
            Route::post('/',         [TierController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [TierController::class, 'edit'])->name('edit');
            Route::put('/{id}',      [TierController::class, 'update'])->name('update');
            Route::delete('/{id}',   [TierController::class, 'destroy'])->name('destroy');
        });

        // Members
        Route::prefix('membership/members')->name('members.')->group(function () {
            Route::get('/',               [MemberController::class, 'index'])->name('index');
            Route::get('/{id}',           [MemberController::class, 'show'])->name('show');
            Route::post('/{id}/cancel',   [MemberController::class, 'cancel'])->name('cancel');
        });

        // Content access restrictions
        Route::prefix('membership/content-access')->name('content-access.')->group(function () {
            Route::get('/',                      [ContentAccessController::class, 'index'])->name('index');
            Route::post('/',                     [ContentAccessController::class, 'store'])->name('store');
            Route::delete('/{contentId}',        [ContentAccessController::class, 'destroy'])->name('destroy');
        });

        // Settings
        Route::get('membership/settings',  [SettingsController::class, 'index'])->name('settings.index');
        Route::post('membership/settings', [SettingsController::class, 'update'])->name('settings.update');
    });

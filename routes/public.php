<?php

use Contensio\Membership\Http\Controllers\Frontend\AccountController;
use Contensio\Membership\Http\Controllers\Frontend\SubscriptionController;
use Illuminate\Support\Facades\Route;

// Webhook - bypass CSRF
Route::post('/membership/webhook', [SubscriptionController::class, 'webhook'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('contensio-membership.public.webhook');

Route::middleware('web')->prefix('membership')->name('contensio-membership.public.')->group(function () {
    // Public pricing page
    Route::get('/pricing', [SubscriptionController::class, 'pricing'])->name('pricing');

    // Subscribe (requires login)
    Route::post('/subscribe/{slug}', [SubscriptionController::class, 'subscribe'])->name('subscribe');

    // Stripe redirect endpoints
    Route::get('/success', [SubscriptionController::class, 'success'])->name('success');
    Route::get('/cancel',  [SubscriptionController::class, 'cancel'])->name('cancel');

    // Member account dashboard (requires auth - enforced in controller constructor)
    Route::get('/account',         [AccountController::class, 'index'])->name('account');
    Route::post('/billing-portal', [AccountController::class, 'billingPortal'])->name('billing-portal');
    Route::post('/cancel-subscription', [AccountController::class, 'cancelSubscription'])->name('cancel-subscription');
});

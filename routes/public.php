<?php

use Contensio\Donations\Http\Controllers\Frontend\DonateController;
use Contensio\Donations\Support\DonationsConfig;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    $slug = DonationsConfig::pageSlug();

    Route::get('/' . $slug . '/{slug}',                [DonateController::class, 'show'])           ->name('contensio-donations.public.show');
    Route::post('/' . $slug . '/{slug}/stripe',        [DonateController::class, 'stripeCheckout']) ->name('contensio-donations.public.stripe');
    Route::post('/' . $slug . '/{slug}/paypal/capture', [DonateController::class, 'paypalCapture']) ->name('contensio-donations.public.paypal.capture');
    Route::get('/' . $slug . '/{slug}/success',        [DonateController::class, 'success'])        ->name('contensio-donations.public.success');
});

// Stripe webhook (no CSRF)
Route::post('/webhooks/donations/stripe', [DonateController::class, 'stripeWebhook'])
    ->name('contensio-donations.webhook.stripe');

<?php

use Contensio\Donations\Http\Controllers\Admin\CampaignController;
use Contensio\Donations\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->name('contensio-donations.')
    ->group(function () {

        Route::prefix('donations')->name('admin.')->group(function () {
            Route::get('/',                [CampaignController::class, 'index'])     ->name('index');
            Route::get('/create',          [CampaignController::class, 'create'])    ->name('create');
            Route::post('/',               [CampaignController::class, 'store'])     ->name('store');
            Route::get('/{id}/edit',       [CampaignController::class, 'edit'])      ->name('edit');
            Route::put('/{id}',            [CampaignController::class, 'update'])    ->name('update');
            Route::delete('/{id}',         [CampaignController::class, 'destroy'])   ->name('destroy');
            Route::get('/{id}/donations',  [CampaignController::class, 'donations']) ->name('donations');
        });

        Route::prefix('donations/settings')->name('settings.')->group(function () {
            Route::get('/',  [SettingsController::class, 'index'])  ->name('index');
            Route::post('/', [SettingsController::class, 'update']) ->name('update');
        });
    });

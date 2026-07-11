<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SenderEmailController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\RecipientController;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('sender-emails', SenderEmailController::class);

Route::resource('campaigns', CampaignController::class);

Route::prefix('campaigns/{campaign}')
    ->name('campaigns.')
    ->group(function () {

        Route::get(
            'recipients',
            [RecipientController::class, 'index']
        )->name('recipients.index');

        Route::get(
            'recipients/upload',
            [RecipientController::class, 'create']
        )->name('recipients.create');

        Route::post(
            'recipients/upload',
            [RecipientController::class, 'store']
        )->name('recipients.store');
    });

Route::post(
    '/campaigns/{campaign}/start',
    [CampaignController::class, 'start']
)->name('campaigns.start');

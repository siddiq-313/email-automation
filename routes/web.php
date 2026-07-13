<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SenderEmailController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\RecipientController;
use App\Http\Controllers\EmailLogController;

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

        Route::delete(
            'recipients',
            [RecipientController::class, 'clearRecipients']
        )->name('recipients.clear');
    });

Route::post(
    '/campaigns/{campaign}/start',
    [CampaignController::class, 'start']
)->name('campaigns.start');

Route::post(
    '/campaigns/{campaign}/pause',
    [CampaignController::class, 'pause']
)->name('campaigns.pause');

Route::post(
    '/campaigns/{campaign}/resume',
    [CampaignController::class, 'resume']
)->name('campaigns.resume');

Route::post(
    '/campaigns/{campaign}/cancel',
    [CampaignController::class, 'cancel']
)->name('campaigns.cancel');

Route::get('logs', EmailLogController::class)->name('logs.index');


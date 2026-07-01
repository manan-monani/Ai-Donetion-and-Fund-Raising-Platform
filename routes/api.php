<?php

use App\Http\Controllers\Api\Admin\CampaignController as AdminCampaignController;
use App\Http\Controllers\Api\Admin\CampaignUpdateController as AdminCampaignUpdateController;
use App\Http\Controllers\Api\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\CampaignDonationController;
use App\Http\Controllers\Api\CampaignUpdateController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('campaigns', [CampaignController::class, 'index']);
Route::get('campaigns/{campaign:slug}', [CampaignController::class, 'show']);
Route::post('campaigns/{campaign:slug}/donations', [CampaignDonationController::class, 'store']);
Route::get('campaigns/{campaign:slug}/donations/recent', [CampaignDonationController::class, 'recent']);
Route::get('campaigns/{campaign:slug}/updates', [CampaignUpdateController::class, 'index']);
Route::post('payments/paypal/capture', [PaymentController::class, 'capturePaypal']);
Route::post('payments/stripe/confirm', [PaymentController::class, 'confirmStripe']);

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::post('campaigns', [AdminCampaignController::class, 'store']);
    Route::put('campaigns/{campaign}', [AdminCampaignController::class, 'update']);
    Route::post('campaigns/{campaign}/publish', [AdminCampaignController::class, 'publish']);
    Route::post('campaigns/{campaign}/complete', [AdminCampaignController::class, 'complete']);

    Route::get('donations', [AdminDonationController::class, 'index']);
    Route::post('donations/{donation}/verify', [AdminDonationController::class, 'verify']);
    Route::post('donations/{donation}/reject', [AdminDonationController::class, 'reject']);

    Route::post('campaigns/{campaign}/updates', [AdminCampaignUpdateController::class, 'store']);
    Route::delete('campaign-updates/{campaignUpdate}', [AdminCampaignUpdateController::class, 'destroy']);
});

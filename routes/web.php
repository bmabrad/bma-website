<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaunchpadController;
use App\Http\Controllers\LaunchpadWebhookController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\SubscribeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/subscribe', [SubscribeController::class, 'store'])->name('subscribe');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/privacy', [LegalController::class, 'privacy'])->name('privacy');
Route::get('/terms', [LegalController::class, 'terms'])->name('terms');

Route::get('/launchpad', [LaunchpadController::class, 'index'])->name('launchpad');
Route::get('/done-for-you', [LaunchpadController::class, 'doneForYou'])->name('done-for-you');
Route::post('/launchpad/checkout', [LaunchpadController::class, 'checkout'])->name('launchpad.checkout');
Route::get('/launchpad/success', [LaunchpadController::class, 'success'])->name('launchpad.success');
Route::get('/launchpad/{token}', [LaunchpadController::class, 'chat'])->name('launchpad.chat');
Route::post('/launchpad/{token}/message', [LaunchpadController::class, 'message'])->name('launchpad.message')->middleware('throttle:30,1');
Route::post('/launchpad/webhook', [LaunchpadWebhookController::class, 'handle'])->name('launchpad.webhook')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

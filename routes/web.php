<?php

use App\Http\Controllers\AiPostController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LiveStreamController;
use App\Http\Controllers\SocialPostController;
use App\Http\Controllers\StreamDestinationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('brands', BrandController::class);
    Route::resource('campaigns', CampaignController::class);
    Route::resource('social-posts', SocialPostController::class);
    Route::resource('leads', LeadController::class);
    Route::resource('stream-destinations', StreamDestinationController::class);

    Route::get('/ai-generator', [AiPostController::class, 'index'])->name('ai-generator.index');
    Route::post('/ai-generator/generate', [AiPostController::class, 'generate'])
        ->middleware('throttle:10,1')
        ->name('ai-generator.generate');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');

    Route::get('/live-streams', [LiveStreamController::class, 'index'])->name('live-streams.index');
    Route::get('/live-streams/create', [LiveStreamController::class, 'create'])->name('live-streams.create');
    Route::post('/live-streams', [LiveStreamController::class, 'store'])->name('live-streams.store');
    Route::get('/live-streams/{stream}', [LiveStreamController::class, 'show'])->name('live-streams.show');
    Route::post('/live-streams/{stream}/start', [LiveStreamController::class, 'start'])->name('live-streams.start');
    Route::post('/live-streams/{stream}/stop', [LiveStreamController::class, 'stop'])->name('live-streams.stop');
    Route::delete('/live-streams/{stream}', [LiveStreamController::class, 'destroy'])->name('live-streams.destroy');
});

require __DIR__.'/auth.php';

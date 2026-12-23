<?php

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FleetUnitController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\SiteLockController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\QuoteRequestController as AdminQuoteRequestController;
use App\Http\Controllers\Admin\ServiceItemController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\QuoteRequestController;
use Illuminate\Support\Facades\Route;

// Web pública
Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/conocenos', [PublicSiteController::class, 'about'])->name('about');
Route::get('/servicios', [PublicSiteController::class, 'services'])->name('services');
Route::get('/servicios/{service:slug}', [PublicSiteController::class, 'service'])->name('services.show');
Route::get('/flota', [PublicSiteController::class, 'fleetPage'])->name('fleet');
Route::get('/contacto', [PublicSiteController::class, 'contact'])->name('contact');
Route::post('/contacto', [ContactMessageController::class, 'store'])->middleware('throttle:6,1')->name('contact.store');
Route::get('/cotizar', [PublicSiteController::class, 'quote'])->name('quote');
Route::post('/cotizar', [QuoteRequestController::class, 'store'])->middleware('throttle:6,1')->name('quote.store');

// Panel de administración
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');

        Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
        Route::get('/banners/{banner}/edit', [BannerController::class, 'edit'])->name('banners.edit');
        Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update');

        Route::resource('/services', ServiceItemController::class)->names('services')->except(['show']);
        Route::resource('/fleet', FleetUnitController::class)->names('fleet')->except(['show']);

        Route::get('/gallery', [GalleryImageController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [GalleryImageController::class, 'store'])->name('gallery.store');
        Route::post('/gallery/import', [GalleryImageController::class, 'import'])->name('gallery.import');
        Route::put('/gallery/{gallery}', [GalleryImageController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{gallery}', [GalleryImageController::class, 'destroy'])->name('gallery.destroy');

        Route::get('/security', [SiteLockController::class, 'edit'])->name('security.edit');
        Route::put('/security', [SiteLockController::class, 'update'])->name('security.update');

        Route::get('/quotes', [AdminQuoteRequestController::class, 'index'])->name('quotes.index');
        Route::get('/quotes/{quote}', [AdminQuoteRequestController::class, 'show'])->name('quotes.show');
        Route::put('/quotes/{quote}', [AdminQuoteRequestController::class, 'update'])->name('quotes.update');
        Route::delete('/quotes/{quote}', [AdminQuoteRequestController::class, 'destroy'])->name('quotes.destroy');

        Route::get('/messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [AdminContactMessageController::class, 'show'])->name('messages.show');
        Route::delete('/messages/{message}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/sections', [PageSectionController::class, 'index'])->name('sections.index');
        Route::get('/sections/{section}/edit', [PageSectionController::class, 'edit'])->name('sections.edit');
        Route::put('/sections/{section}', [PageSectionController::class, 'update'])->name('sections.update');
    });
});

require __DIR__ . '/auth.php';

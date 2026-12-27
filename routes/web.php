<?php

use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminInquiryController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\AnalyticsConsentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\AdminAuthenticate;
use App\Http\Middleware\AdminPermission;
use App\Http\Middleware\TrackPageView;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::post('/analytics-consent', [AnalyticsConsentController::class, 'store'])->name('analytics.consent');

Route::middleware([TrackPageView::class])->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/p/{slug}', [PageController::class, 'page'])->name('pages.show');
    Route::get('/products', [PageController::class, 'products'])->name('products');
    Route::get('/products/{slug}', [PageController::class, 'product'])->name('products.show');
    Route::get('/services', [PageController::class, 'services'])->name('services');
    Route::get('/clients', [PageController::class, 'clients'])->name('clients');
    Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
    Route::get('/blog', [PageController::class, 'blog'])->name('blog');
    Route::get('/blog/{slug}', [PageController::class, 'post'])->name('blog.show');
    Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

    Route::redirect('/index.html', '/', 301);
    Route::redirect('/about.html', '/about', 301);
    Route::redirect('/products.html', '/products', 301);
    Route::redirect('/services.html', '/services', 301);
    Route::redirect('/clients.html', '/clients', 301);
    Route::redirect('/contact.html', '/contact', 301);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::middleware([AdminAuthenticate::class])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::middleware([AdminPermission::class . ':analytics.view'])->group(function () {
            Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics');
        });
        Route::middleware([AdminPermission::class . ':inquiries.manage'])->group(function () {
            Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
            Route::get('/inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
            Route::patch('/inquiries/{inquiry}/status', [AdminInquiryController::class, 'updateStatus'])->name('inquiries.status');
        });
        Route::middleware([AdminPermission::class . ':gallery.manage'])->group(function () {
            Route::get('/gallery', [AdminGalleryController::class, 'index'])->name('gallery.index');
            Route::get('/gallery/create', [AdminGalleryController::class, 'create'])->name('gallery.create');
            Route::post('/gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
            Route::get('/gallery/{galleryItem}/edit', [AdminGalleryController::class, 'edit'])->name('gallery.edit');
            Route::put('/gallery/{galleryItem}', [AdminGalleryController::class, 'update'])->name('gallery.update');
            Route::delete('/gallery/{galleryItem}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');
        });
        Route::middleware([AdminPermission::class . ':content.manage'])->group(function () {
            Route::get('/content/{type}', [AdminContentController::class, 'index'])->name('content.index');
            Route::get('/content/{type}/create', [AdminContentController::class, 'create'])->name('content.create');
            Route::post('/content/{type}', [AdminContentController::class, 'store'])->name('content.store');
            Route::get('/content/{type}/{item}/edit', [AdminContentController::class, 'edit'])->name('content.edit');
            Route::put('/content/{type}/{item}', [AdminContentController::class, 'update'])->name('content.update');
            Route::delete('/content/{type}/{item}', [AdminContentController::class, 'destroy'])->name('content.destroy');
        });
        Route::middleware([AdminPermission::class . ':settings.manage'])->group(function () {
            Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings');
            Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
        });
        Route::middleware([AdminPermission::class . ':users.manage'])->group(function () {
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        });
    });
});

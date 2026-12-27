<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\TrackPageView;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', TrackPageView::class])->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/products', [PageController::class, 'products'])->name('products');
    Route::get('/services', [PageController::class, 'services'])->name('services');
    Route::get('/clients', [PageController::class, 'clients'])->name('clients');
    Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
    Route::get('/blog', [PageController::class, 'blog'])->name('blog');
    Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');

    Route::post('/contact', [ContactController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('contact.store');

    // Preserve legacy URLs with permanent redirects.
    Route::redirect('/index.html', '/', 301);
    Route::redirect('/about.html', '/about', 301);
    Route::redirect('/products.html', '/products', 301);
    Route::redirect('/services.html', '/services', 301);
    Route::redirect('/clients.html', '/clients', 301);
    Route::redirect('/contact.html', '/contact', 301);
});

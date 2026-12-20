<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/products', 'products')->name('products');
    Route::get('/products/{slug}', 'product')->name('products.show');
    Route::get('/quality', 'quality')->name('quality');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/quote', 'quote')->name('quote');
    Route::get('/robots.txt', 'robots')->name('robots');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
});

Route::post('/quote', [QuoteController::class, 'store'])->name('quote.store');

<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');

    Route::get('/portfolio', 'portfolio')->name('portfolio');
    Route::get('/portfolio/{slug}', 'portfolioDetail')->name('portfolio.detail');

    Route::get('/blog', 'blog')->name('blog');
    Route::get('/blog/{slug}', 'blogDetail')->name('blog.detail');
    Route::post('/blog/{slug}/comments', 'storeComment')->name('blog.comments.store');

    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'sendContact')->name('contact.send');
});
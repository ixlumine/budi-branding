<?php

use App\Http\Controllers\ManageBlogController;
use App\Http\Controllers\ManagePortfolioController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Route Publik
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

// Route Pengelolaan Data (CRUD)
Route::prefix('manage')->name('manage.')->group(function () {
    Route::get('/', fn () => redirect()->route('manage.portfolios.index'))->name('index');
    Route::resource('portfolios', ManagePortfolioController::class)->except(['show']);
    Route::resource('blogs', ManageBlogController::class)->except(['show']);
});
<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function() {

    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle);
    });

    Route::get('/', [App\Http\Controllers\HomeController::class,'index'])->name('home');
    Route::get('/insight/{slug?}', [ArticleController::class, 'index'])->name('insight');
    Route::get('/contact', [App\Http\Controllers\ContactController::class,'index'])->name('contact');
    // Route::get('/insight/{slug}', [ArticleController::class, 'show'])->name('insight.show');
    Route::post('/contact', [App\Http\Controllers\ContactController::class,'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');


});




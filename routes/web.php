<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductQuoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/cortinas/{product}', [CatalogController::class, 'show'])->name('products.show');
Route::post('/cortinas/{product}/orcamento', ProductQuoteController::class)->name('quotes.calculate');

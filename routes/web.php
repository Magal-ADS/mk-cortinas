<?php

use App\Http\Controllers\Admin\AdminQuoteController;
use App\Http\Controllers\Admin\CommercialSettingController;
use App\Http\Controllers\Admin\CurtainModelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ProductColorController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductQuoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/cortinas/{product}', [CatalogController::class, 'show'])->name('products.show');
Route::post('/cortinas/{product}/orcamento', ProductQuoteController::class)->name('quotes.calculate');

Route::prefix('admin')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:admin-login')->name('admin.login.store');

    Route::middleware(['auth', 'can:access-admin'])->group(function (): void {
        Route::get('/', DashboardController::class)->name('admin.dashboard');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('admin.logout');

        Route::get('quotes', [AdminQuoteController::class, 'index'])->name('admin.quotes.index');
        Route::post('quotes', [AdminQuoteController::class, 'calculate'])->name('admin.quotes.calculate');

        Route::get('commercial/{section?}', [CommercialSettingController::class, 'index'])->name('admin.commercial.index');
        Route::post('commercial/{section}', [CommercialSettingController::class, 'store'])->name('admin.commercial.store');
        Route::put('commercial/{section}/{record}', [CommercialSettingController::class, 'update'])->whereNumber('record')->name('admin.commercial.update');

        Route::resource('models', CurtainModelController::class)
            ->parameters(['models' => 'curtain_model'])
            ->except(['show', 'destroy'])
            ->names('admin.models');
        Route::resource('products', ProductController::class)
            ->except(['show', 'destroy'])
            ->names('admin.products');
        Route::post('products/{product}/colors', [ProductColorController::class, 'store'])->name('admin.products.colors.store');
        Route::put('products/{product}/colors/{color}', [ProductColorController::class, 'update'])->scopeBindings()->name('admin.products.colors.update');
        Route::post('products/{product}/images', [ProductImageController::class, 'store'])->name('admin.products.images.store');
        Route::patch('products/{product}/images/{image}', [ProductImageController::class, 'update'])->scopeBindings()->name('admin.products.images.update');
        Route::delete('products/{product}/images/{image}', [ProductImageController::class, 'destroy'])->scopeBindings()->name('admin.products.images.destroy');
    });
});

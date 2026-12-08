<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PriceItemController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    // Customers
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    // Price list
    Route::get('/price-list', [PriceItemController::class, 'index'])->name('price-items.index');
    Route::post('/price-list', [PriceItemController::class, 'store'])->name('price-items.store');
    Route::put('/price-list/{priceItem}', [PriceItemController::class, 'update'])->name('price-items.update');
    Route::delete('/price-list/{priceItem}', [PriceItemController::class, 'destroy'])->name('price-items.destroy');

    // Settings
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::put('/settings/account', [SettingsController::class, 'updateAccount'])->name('settings.account');

    // Documents (one document = invoice, quotation or warranty card)
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    Route::get('/documents/{document}/preview', [DocumentController::class, 'preview'])->name('documents.preview');
    Route::get('/documents/{document}/pdf', [DocumentController::class, 'pdf'])->name('documents.pdf');

    // Lists + create, per type: /invoices, /quotations, /warranty
    $slugs = implode('|', array_keys(DocumentController::SLUGS));
    Route::get('/{slug}', [DocumentController::class, 'index'])->where('slug', $slugs)->name('documents.index');
    Route::get('/{slug}/new', [DocumentController::class, 'create'])->where('slug', $slugs)->name('documents.create');
    Route::post('/{slug}', [DocumentController::class, 'store'])->where('slug', $slugs)->name('documents.store');
});

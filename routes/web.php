<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/cv', [App\Http\Controllers\PortfolioController::class, 'cv'])->name('portfolio.cv');
Route::get('/camera', [App\Http\Controllers\PortfolioController::class, 'camera'])->name('portfolio.camera');
Route::post('/contact', [App\Http\Controllers\PortfolioController::class, 'contactSubmit'])->name('contact.submit');

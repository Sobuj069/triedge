<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/api/solar-system', [PortfolioController::class, 'apiIndex'])->name('api.solar-system');
Route::post('/api/enquiries', [EnquiryController::class, 'store'])->name('api.enquiries.store');

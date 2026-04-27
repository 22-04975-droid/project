<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes — LAD Enterprises OPC
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/projects', [HomeController::class, 'projects'])->name('projects');
Route::get('/products', [HomeController::class, 'products'])->name('products');
Route::get('/discover', [HomeController::class, 'discover'])->name('discover');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Services
Route::prefix('services')->name('services.')->group(function () {
    Route::get('/solar-power', [HomeController::class, 'solar'])->name('solar');
    Route::get('/cctv-security', [HomeController::class, 'cctv'])->name('cctv');
    Route::get('/deep-well-drilling', [HomeController::class, 'drilling'])->name('drilling');
    Route::get('/glass-aluminum', [HomeController::class, 'glass'])->name('glass');
});

// Contact form submission
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

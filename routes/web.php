<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Main Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/services/laser-cutting', [HomeController::class, 'laserCutting'])->name('services.laser-cutting');
Route::get('/services/fabrication', [HomeController::class, 'fabrication'])->name('services.fabrication');
Route::get('/services/banding', [HomeController::class, 'banding'])->name('services.banding');
Route::get('/services/machinery-development', [HomeController::class, 'machineryDevelopment'])->name('services.machinery-development');
Route::get('/services/garbage-machines', [HomeController::class, 'garbageMachines'])->name('services.garbage-machines');
Route::get('/services/elevator-parts', [HomeController::class, 'elevatorParts'])->name('services.elevator-parts');
Route::get('/services/camera-service', [HomeController::class, 'cameraService'])->name('services.camera-service');
Route::get('/services/industrial-racks', [HomeController::class, 'industrialRacks'])->name('services.industrial-racks');
Route::get('/products', [HomeController::class, 'products'])->name('products');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitInquiry'])->name('contact.submit');

// Admin Routes
use App\Http\Controllers\AdminController;

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');
    
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('admin.inquiries');
        Route::post('/inquiries/{id}/status', [HomeController::class, 'updateInquiryStatus'])->name('admin.inquiries.status');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    });
});

// Set admin login as default login route
Route::get('/login', function() {
    return redirect()->route('admin.login');
})->name('login');

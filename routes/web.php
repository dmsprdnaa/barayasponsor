<?php

use Illuminate\Support\Facades\Route;

// =============================
// FRONTEND COMPANY PAGE
// =============================
use App\Http\Controllers\CompanyPageController;

Route::get('/', [CompanyPageController::class, 'index'])
    ->name('company.index');


// =============================
// LOGIN ADMIN
// =============================
use App\Http\Controllers\AdminAuthController;

// Form Login
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

// Proses Login
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');

// Logout
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


// =============================
// ADMIN DASHBOARD
// =============================
Route::middleware('admin')->get('/admin/dashboard', function () {
    return view('admin.dashboard');   // Pastikan file: resources/views/admin/dashboard.blade.php
})->name('admin.dashboard');


// =============================
// ADMIN PANEL (protected)
// =============================
use App\Http\Controllers\Admin\CompanySliderController;
use App\Http\Controllers\Admin\CompanyAboutController;
use App\Http\Controllers\Admin\CompanyAboutItemController;
use App\Http\Controllers\Admin\CompanyServiceController;
use App\Http\Controllers\Admin\CompanyProjectController;
use App\Http\Controllers\Admin\CompanyContactController;
use App\Http\Controllers\Admin\SocialLinkController;

Route::middleware('admin')
    ->prefix('admin/company')
    ->name('admin.company.')
    ->group(function () {

        /* -----------------------------
         |  SLIDER
        ------------------------------*/
        Route::get('/slider', [CompanySliderController::class, 'index'])->name('slider.index');
        Route::get('/slider/create', [CompanySliderController::class, 'create'])->name('slider.create');
        Route::post('/slider/store', [CompanySliderController::class, 'store'])->name('slider.store');
        Route::get('/slider/edit/{id}', [CompanySliderController::class, 'edit'])->name('slider.edit');
        Route::post('/slider/update/{id}', [CompanySliderController::class, 'update'])->name('slider.update');
        Route::delete('/slider/delete/{id}', [CompanySliderController::class, 'destroy'])->name('slider.delete');


        /* -----------------------------
         |  ABOUT
        ------------------------------*/
        Route::get('/about', [CompanyAboutController::class, 'index'])->name('about.index');
        Route::post('/about/update', [CompanyAboutController::class, 'update'])->name('about.update');


        /* -----------------------------
         |  ABOUT ITEMS
        ------------------------------*/
        Route::get('/about/items', [CompanyAboutItemController::class, 'index'])->name('aboutitems.index');
        Route::get('/about/items/create', [CompanyAboutItemController::class, 'create'])->name('aboutitems.create');
        Route::post('/about/items/store', [CompanyAboutItemController::class, 'store'])->name('aboutitems.store');
        Route::get('/about/items/edit/{id}', [CompanyAboutItemController::class, 'edit'])->name('aboutitems.edit');
        Route::post('/about/items/update/{id}', [CompanyAboutItemController::class, 'update'])->name('aboutitems.update');
        Route::delete('/about/items/delete/{id}', [CompanyAboutItemController::class, 'destroy'])->name('aboutitems.delete');


        /* -----------------------------
         |  SERVICES (1 file modal CRUD)
         ------------------------------*/
        Route::get('/services', [CompanyServiceController::class, 'index'])->name('services.index');
        Route::post('/services/store', [CompanyServiceController::class, 'store'])->name('services.store');
        Route::put('/services/update/{id}', [CompanyServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/delete/{id}', [CompanyServiceController::class, 'destroy'])->name('services.destroy');


        /* -----------------------------
         |  PROJECTS (1 file CRUD)
        ------------------------------*/
        Route::get('/projects', [CompanyProjectController::class, 'index'])->name('projects.index');
        Route::post('/projects/store', [CompanyProjectController::class, 'store'])->name('projects.store');
        Route::put('/projects/update/{id}', [CompanyProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/delete/{id}', [CompanyProjectController::class, 'destroy'])->name('projects.destroy');


        /* -----------------------------
         |  CONTACT
        ------------------------------*/
        Route::get('/contact', [CompanyContactController::class, 'index'])->name('contact.index');
        Route::post('/contact/update', [CompanyContactController::class, 'update'])->name('contact.update');


        /* -----------------------------
         |  SOCIAL ICONS
         ------------------------------*/
        Route::get('/socialicon', [SocialLinkController::class, 'index'])->name('socialicon.index');
        Route::post('/socialicon/store', [SocialLinkController::class, 'store'])->name('socialicon.store');
        Route::put('/socialicon/update/{id}', [SocialLinkController::class, 'update'])->name('socialicon.update'); // <-- ganti POST jadi PUT
        Route::delete('/socialicon/delete/{id}', [SocialLinkController::class, 'destroy'])->name('socialicon.delete');
    });

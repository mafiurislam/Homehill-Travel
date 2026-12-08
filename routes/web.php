<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\TourPackageController;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/group-tours', [TourPackageController::class, 'byCategory'])->defaults('category', 'group-tour')->name('group-tours');
Route::get('/corporate-tours', [TourPackageController::class, 'byCategory'])->defaults('category', 'corporate-tour')->name('corporate-tours');
Route::get('/excursions', [TourPackageController::class, 'byCategory'])->defaults('category', 'excursion')->name('excursions');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');

// Packages
Route::get('/packages', [TourPackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{category}', [TourPackageController::class, 'byCategory'])->name('packages.category');
Route::get('/package/{slug}', [TourPackageController::class, 'show'])->name('packages.show');
Route::get('/api/package/{id}', [TourPackageController::class, 'apiDetail'])->name('api.package.detail');

// Inquiries & Bookings
Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');

// Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Panel Protected Routes
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function (): void {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Global & Page-by-Page Section Editors
    Route::prefix('pages')->name('pages.')->group(function (): void {
        Route::get('/global', [AdminPageController::class, 'global'])->name('global');
        Route::post('/global', [AdminPageController::class, 'updateGlobal'])->name('global.update');

        Route::get('/home', [AdminPageController::class, 'home'])->name('home');
        Route::post('/home', [AdminPageController::class, 'updateHome'])->name('home.update');
        Route::delete('/home/slides/{index}', [AdminPageController::class, 'deleteHeroSlide'])->name('home.slide.delete');

        Route::get('/about', [AdminPageController::class, 'about'])->name('about');
        Route::post('/about', [AdminPageController::class, 'updateAbout'])->name('about.update');

        Route::get('/services', [AdminPageController::class, 'services'])->name('services');
        Route::post('/services', [AdminPageController::class, 'updateServices'])->name('services.update');

        Route::get('/packages-page', [AdminPageController::class, 'packagesPage'])->name('packages-page');
        Route::post('/packages-page', [AdminPageController::class, 'updatePackagesPage'])->name('packages-page.update');

        Route::get('/gallery-page', [AdminPageController::class, 'galleryPage'])->name('gallery-page');
        Route::post('/gallery-page', [AdminPageController::class, 'updateGalleryPage'])->name('gallery-page.update');

        Route::get('/contact', [AdminPageController::class, 'contact'])->name('contact');
        Route::post('/contact', [AdminPageController::class, 'updateContact'])->name('contact.update');

        Route::get('/specialty-tours', [AdminPageController::class, 'specialtyTours'])->name('specialty-tours');
        Route::post('/specialty-tours', [AdminPageController::class, 'updateSpecialtyTours'])->name('specialty-tours.update');

        Route::get('/legal', [AdminPageController::class, 'legal'])->name('legal');
        Route::post('/legal', [AdminPageController::class, 'updateLegal'])->name('legal.update');
    });

    // Admin Account & Credentials
    Route::get('/account', [AdminPageController::class, 'account'])->name('account');
    Route::post('/account', [AdminPageController::class, 'updateAccount'])->name('account.update');

    // Inquiries
    Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('inquiries');
    Route::post('/inquiries/{id}/status', [AdminController::class, 'updateInquiryStatus'])->name('inquiries.status');
    Route::delete('/inquiries/{id}', [AdminController::class, 'deleteInquiry'])->name('inquiries.delete');

    // Packages CRUD
    Route::get('/packages', [AdminController::class, 'packages'])->name('packages.index');
    Route::get('/packages/create', [AdminController::class, 'createPackage'])->name('packages.create');
    Route::post('/packages', [AdminController::class, 'storePackage'])->name('packages.store');
    Route::get('/packages/{id}/edit', [AdminController::class, 'editPackage'])->name('packages.edit');
    Route::put('/packages/{id}', [AdminController::class, 'updatePackage'])->name('packages.update');
    Route::delete('/packages/{id}', [AdminController::class, 'deletePackage'])->name('packages.delete');
    Route::delete('/packages/{id}/gallery/{index}', [AdminController::class, 'deletePackageGalleryImage'])->name('packages.gallery.delete');

    // Categories CRUD
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');

    // Testimonials CRUD
    Route::get('/testimonials', [AdminController::class, 'testimonials'])->name('testimonials.index');
    Route::post('/testimonials', [AdminController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::put('/testimonials/{id}', [AdminController::class, 'updateTestimonial'])->name('testimonials.update');
    Route::delete('/testimonials/{id}', [AdminController::class, 'deleteTestimonial'])->name('testimonials.delete');

    // Gallery CRUD
    Route::get('/gallery', [AdminController::class, 'gallery'])->name('gallery.index');
    Route::post('/gallery', [AdminController::class, 'storeGallery'])->name('gallery.store');
    Route::put('/gallery/{id}', [AdminController::class, 'updateGallery'])->name('gallery.update');
    Route::delete('/gallery/{id}', [AdminController::class, 'deleteGallery'])->name('gallery.delete');
});

<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TourController;
use App\Models\Tour;
use Illuminate\Support\Facades\Route;

/* ---------- Public site ---------- */
Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:6,1')->name('contact.send');
Route::post('/newsletter', [PageController::class, 'subscribe'])->middleware('throttle:6,1')->name('newsletter');

Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{destination}', [DestinationController::class, 'show'])->name('destinations.show');

Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{tour}', [TourController::class, 'show'])->name('tours.show');
Route::post('/tours/{tour}/reviews', [TourController::class, 'review'])->middleware('throttle:6,1')->name('tours.review');
Route::post('/tours/{tour}/wishlist', [TourController::class, 'wishlist'])->middleware('auth')->name('tours.wishlist');
Route::post('/tours/{tour}/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');
Route::get('/tours/{tour}/checkout', fn (Tour $tour) => redirect()->route('tours.show', $tour));
Route::post('/tours/{tour}/book', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('bookings.store');
Route::get('/bookings/{reference}', [BookingController::class, 'show'])->name('bookings.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{post}/comments', [BlogController::class, 'comment'])->middleware('throttle:6,1')->name('blog.comment');

Route::get('/p/{page}', [PageController::class, 'show'])->name('pages.show');

/* ---------- Customer auth ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/account', [AuthController::class, 'account'])->name('account');
    Route::put('/account', [AuthController::class, 'updateProfile'])->name('account.update');
});

/* ---------- Admin ---------- */
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::get('/settings', [Admin\SettingsController::class, 'edit'])->name('settings');
    Route::put('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');

    Route::controller(Admin\ResourceController::class)->prefix('{slug}')->name('resource.')
        ->where(['slug' => '[a-z-]+', 'id' => '[0-9]+'])->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/export', 'export')->name('export');
            Route::post('/bulk', 'bulk')->name('bulk');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
});

<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AmenityController as AdminAmenityController;
use App\Http\Controllers\Admin\CafeOrderController as AdminCafeOrderController;
use App\Http\Controllers\Admin\CafeStaffController as AdminCafeStaffController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GuestController as AdminGuestController;
use App\Http\Controllers\Admin\HotelSettingController as AdminHotelSettingController;
use App\Http\Controllers\Admin\MenuCategoryController as AdminMenuCategoryController;
use App\Http\Controllers\Admin\MenuItemController as AdminMenuItemController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\RoomTypeController as AdminRoomTypeController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CafeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransPaymentController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\PublicReviewController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:10,1')->name('register.store');
});
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{roomType}', [RoomController::class, 'show'])->name('rooms.show');
Route::post('/rooms/{roomType}/reviews', [PublicReviewController::class, 'store'])
    ->middleware(['auth', 'throttle:5,1'])
    ->name('rooms.reviews.store');
Route::middleware('auth')->group(function (): void {
    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/cafe/orders', [CafeController::class, 'store'])->name('cafe.orders.store');
});
Route::get('/booking/{reservation}/confirmation', [BookingController::class, 'confirmation'])->name('booking.confirmation');
Route::post('/payments/midtrans/notification', [MidtransPaymentController::class, 'notification'])->name('payment.notification');
Route::get('/payments/finish', [MidtransPaymentController::class, 'finish'])->name('payment.finish');
Route::post('/payments/{payment}/snap-token', [MidtransPaymentController::class, 'snapTokenForReservation'])->name('payment.snap-token');
Route::get('/payments/{payment}/status', [MidtransPaymentController::class, 'status'])->name('payment.status');
Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
Route::get('/pesanan-saya', [OrderHistoryController::class, 'index'])->name('orders.history');
Route::post('/favorites/{roomType}', [FavoriteController::class, 'store'])->name('favorites.store');
Route::delete('/favorites/{roomType}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
Route::get('/cafe', [CafeController::class, 'index'])->name('cafe.index');
Route::post('/cafe/orders/{cafeOrder}/snap-token', [MidtransPaymentController::class, 'snapTokenForCafeOrder'])->name('cafe.orders.snap-token');
Route::get('/cafe/orders/{cafeOrder}/status', [MidtransPaymentController::class, 'cafeOrderStatus'])->name('cafe.orders.status');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::prefix('cafe-manager')->name('cafe-manager.')->middleware(['auth', 'cafe_staff'])->group(function (): void {
    Route::resource('menu-categories', AdminMenuCategoryController::class)
        ->except(['show'])
        ->parameters(['menu-categories' => 'menuCategory']);
    Route::resource('menu-items', AdminMenuItemController::class)
        ->except(['show'])
        ->parameters(['menu-items' => 'menuItem']);
});

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminLoginController::class, 'create'])->middleware('guest')->name('login');
    Route::post('/login', [AdminLoginController::class, 'store'])->middleware('guest')->name('login.store');
    Route::post('/logout', [AdminLoginController::class, 'destroy'])->middleware(['auth', 'admin'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('cafe-staff', AdminCafeStaffController::class)
            ->except(['show'])
            ->parameters(['cafe-staff' => 'cafeStaff']);
        Route::resource('amenities', AdminAmenityController::class)->except(['show']);
        Route::resource('room-types', AdminRoomTypeController::class)->except(['show'])->parameters(['room-types' => 'roomType']);
        Route::resource('rooms', AdminRoomController::class)->except(['show']);
        Route::resource('menu-categories', AdminMenuCategoryController::class)->except(['show'])->parameters(['menu-categories' => 'menuCategory']);
        Route::resource('menu-items', AdminMenuItemController::class)->except(['show'])->parameters(['menu-items' => 'menuItem']);
        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::patch('/reservations/{reservation}', [AdminReservationController::class, 'update'])->name('reservations.update');
        Route::get('/guests', [AdminGuestController::class, 'index'])->name('guests.index');
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::patch('/payments/{payment}', [AdminPaymentController::class, 'update'])->name('payments.update');
        Route::get('/cafe-orders', [AdminCafeOrderController::class, 'index'])->name('cafe-orders.index');
        Route::patch('/cafe-orders/{cafeOrder}', [AdminCafeOrderController::class, 'update'])->name('cafe-orders.update');
        Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::patch('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'update'])->name('contact-messages.update');
        Route::delete('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}', [AdminReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('/settings', [AdminHotelSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminHotelSettingController::class, 'update'])->name('settings.update');
    });
});

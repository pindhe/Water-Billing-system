<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConsumerController;
use App\Http\Controllers\MeterReadingController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RateController; 
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\ConsumerAuthController;
use App\Http\Controllers\ConsumerBillController;

// =======================
// Public Homepage / Welcome
// =======================
Route::get('/', function () {
    return view('welcome'); // Everyone can see welcome page
});

// =======================
// Guest Bill Lookup (without login)
// =======================
Route::get('/check-bill', [BillController::class, 'guestLookup'])->name('bills.guest'); 
Route::post('/check-bill/result', [BillController::class, 'guestLookupResult'])->name('bills.guest.result'); 
Route::get('/bills/{id}/pdf', [BillController::class, 'printPdf'])->name('bills.pdf'); 

// =======================
// Admin Dashboard & Resources
// =======================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resources
    Route::resource('consumers', ConsumerController::class);
    Route::resource('meter-readings', MeterReadingController::class);
    Route::resource('rates', RateController::class);
    Route::resource('distributions', DistributionController::class);
    Route::resource('payments', PaymentController::class);

    // Bills CRUD
    Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
    Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');
    Route::post('/bills', [BillController::class, 'store'])->name('bills.store');
    Route::get('/bills/{id}', [BillController::class, 'show'])->name('bills.show');
    Route::get('/bills/{id}/edit', [BillController::class, 'edit'])->name('bills.edit');
    Route::put('/bills/{id}', [BillController::class, 'update'])->name('bills.update');
    Route::delete('/bills/{id}', [BillController::class, 'destroy'])->name('bills.destroy');

    // PDF download for admin
    Route::get('/bills/{id}/pdf', [BillController::class, 'printPdf'])->name('bills.pdf');
});

// =======================
// Consumer Authentication & Portal
// =======================

// Register / Login
Route::get('consumer/register', [ConsumerAuthController::class, 'showRegister'])->name('consumer.register');
Route::post('consumer/register', [ConsumerAuthController::class, 'register']);
Route::get('consumer/login', [ConsumerAuthController::class, 'showLogin'])->name('consumer.login');
Route::post('consumer/login', [ConsumerAuthController::class, 'login']);
Route::post('consumer/logout', [ConsumerAuthController::class, 'logout'])->name('consumer.logout');

// Consumer Dashboard & Bills (Protected)
Route::middleware('auth:consumer')->group(function () {
    Route::get('consumer/dashboard', [ConsumerBillController::class, 'dashboard'])->name('consumer.dashboard');
    Route::get('consumer/bills', [ConsumerBillController::class, 'bills'])->name('consumer.bills');
    Route::get('consumer/bills/{id}/pdf', [ConsumerBillController::class, 'printPdf'])->name('consumer.bills.pdf');
});

// Auth routes for admin
require __DIR__.'/auth.php';

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AgentAuthController;
use App\Http\Controllers\AgentDashboardController;
use App\Http\Controllers\AgentUploadController;
use App\Http\Controllers\TourBookingController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\AdminRegisterController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\DestinationController; 
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;

// Public routes
Route::get('/', fn() => view('welcome'));
Route::get('/home', fn() => view('home'));
Route::get('/service', function () {
    $hotels = App\Models\Hotel::latest()->get();
    $packages = App\Models\Package::latest()->get();
    return view('service', compact('hotels', 'packages'));
});
Route::get('/hotels', fn() => view('hotels'));
Route::get('/cox', fn() => view('cox'));
Route::get('/saint', fn() => view('saint'));
Route::get('/band', fn() => view('band'));
Route::get('/packages_1', fn() => view('packages_1'));
Route::get('/packages_2', fn() => view('packages_2'));
Route::get('/packages_3', fn() => view('packages_3'));
Route::get('/sign_in', fn() => view('sign_in'));
Route::post('/sign_in', [AuthController::class, 'login'])->name('login');
Route::get('/sign_up', fn() => view('sign_up'));
Route::post('/sign_up', [AuthController::class, 'register'])->name('sign_up');

// Frontend Destinations
Route::get('/destinations', [DestinationController::class, 'showDestinations']);
Route::get('/tour-booking', [DestinationController::class, 'showBookingForm']);
Route::get('/api/destinations', [DestinationController::class, 'getDestinations']);
Route::post('/tour-booking', [TourBookingController::class, 'store'])->name('tour.store');

// Agent routes
Route::get('/agent/register', [AgentAuthController::class, 'showRegister'])->name('agent.register');
Route::post('/agent/register', [AgentAuthController::class, 'register']);
Route::get('/agent/login', [AgentAuthController::class, 'showLogin'])->name('agent.login');
Route::post('/agent/login', [AgentAuthController::class, 'login']);

Route::middleware('auth:agent')->group(function () {
    Route::get('/agent/dashboard', [AgentDashboardController::class, 'dashboard'])->name('agent.dashboard');
    Route::post('/agent/upload-room', [AgentDashboardController::class, 'uploadRoom']);
    Route::post('/agent/upload-package', [AgentDashboardController::class, 'uploadPackage']);
});

Route::post('/agent/upload-room', [AgentUploadController::class, 'uploadRoom']);
Route::post('/agent/upload-package', [AgentUploadController::class, 'uploadPackage']);

// Admin routes
Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/register', [AdminRegisterController::class, 'showForm'])->name('admin.register');
Route::post('/admin/register', [AdminRegisterController::class, 'register'])->name('admin.register.submit');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('destinations', AdminDestinationController::class);
    Route::resource('users', UserController::class);
    Route::resource('agents', AgentController::class);
    Route::resource('hotels', App\Http\Controllers\Admin\HotelController::class);
    Route::resource('packages', App\Http\Controllers\Admin\PackageController::class);
    Route::resource('bookings', App\Http\Controllers\Admin\TourBookingController::class);
});


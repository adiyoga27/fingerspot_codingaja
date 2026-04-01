<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User;
use App\Http\Controllers\Admin;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes (already scaffolded but need to ensure it uses proper views later)
Auth::routes(['register' => true]);

Route::get('/home', function() {
    if (auth()->check() && auth()->user()->role === 'superadmin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->name('home');

// USER ROUTES
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [User\DashboardController::class, 'index'])->name('dashboard');
    
    // Devices / Serial Numbers
    Route::resource('devices', User\DeviceController::class);
    Route::post('devices/{device}/webhook', [User\DeviceController::class, 'updateWebhook'])->name('devices.webhook.update');
    
    // API Tester
    Route::get('api-test', [User\ApiTestController::class, 'index'])->name('api-test.index');
    Route::post('api-test', [User\ApiTestController::class, 'testEndpoint'])->name('api-test.submit');
    
    // Attendance
    Route::get('attendance', [User\AttendanceController::class, 'index'])->name('attendance.index');
    
    // Employees
    Route::resource('employees', User\EmployeeController::class)->except(['destroy', 'edit', 'update', 'show']);
    
    // Shifts
    Route::resource('shifts', User\ShiftController::class)->except(['create', 'edit', 'update', 'show', 'destroy']);
    Route::get('shifts/assign', [User\ShiftController::class, 'assignView'])->name('shifts.assign.view');
    Route::post('shifts/assign', [User\ShiftController::class, 'assignStore'])->name('shifts.assign.store');
    
    // Subscriptions
    Route::get('subscriptions', [User\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('subscriptions/checkout/{device}', [User\SubscriptionController::class, 'checkout'])->name('subscriptions.checkout');
});

// ADMIN ROUTES
Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('users', Admin\UserController::class)->only(['index', 'show']);
    Route::post('users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role.update');
    
    Route::resource('devices', Admin\DeviceController::class)->except(['show', 'destroy']);
    
    Route::resource('transactions', Admin\TransactionController::class)->only(['index', 'show']);
    
    Route::get('subscriptions', [Admin\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('subscriptions/override/{device}', [Admin\SubscriptionController::class, 'override'])->name('subscriptions.override');
});

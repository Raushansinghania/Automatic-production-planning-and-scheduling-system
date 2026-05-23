<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSizeController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\ProductionOrderController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SchedulerController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Landing page (public)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes (login, register, etc.) from Breeze
require __DIR__.'/auth.php';

// Authenticated routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Employee Module (managers and admins)
    Route::middleware(['manager'])->group(function () {
        Route::resource('employees', EmployeeController::class)->only(['index', 'show']);
        Route::get('attendances', [\App\Http\Controllers\AttendanceController::class, 'index'])->name('attendances.index');
        Route::get('attendances/mark', [\App\Http\Controllers\AttendanceController::class, 'create'])->name('attendances.create');
        Route::post('attendances', [\App\Http\Controllers\AttendanceController::class, 'store'])->name('attendances.store');
        Route::resource('tasks', \App\Http\Controllers\TaskController::class)->only(['index','store','update']);
        Route::get('/attendance/dashboard', [\App\Http\Controllers\SmartAttendanceController::class, 'dashboard'])->name('attendance.dashboard');
        Route::get('/attendance/qr-board', [\App\Http\Controllers\SmartAttendanceController::class, 'qrBoard'])->name('attendance.qrboard');
        Route::post('/attendance/qr-session', [\App\Http\Controllers\SmartAttendanceController::class, 'generateSession'])->name('attendance.qr-session');
        Route::resource('leave-requests', \App\Http\Controllers\LeaveRequestController::class)->only(['index']);
    });

    // Smart QR attendance routes (all authenticated employees)
    Route::get('/attendance/scan', [\App\Http\Controllers\SmartAttendanceController::class, 'scanPage'])->name('attendance.scan');
    Route::post('/attendance/scan', [\App\Http\Controllers\SmartAttendanceController::class, 'submitScan'])->name('attendance.scan.submit');
    Route::get('/attendance/history', [\App\Http\Controllers\SmartAttendanceController::class, 'history'])->name('attendance.history');
    Route::get('/attendance/report', [\App\Http\Controllers\SmartAttendanceController::class, 'report'])->name('attendance.report');
    Route::get('/attendance/report/pdf', [\App\Http\Controllers\SmartAttendanceController::class, 'downloadPdf'])->name('attendance.report.pdf');
    Route::get('/attendance/leaves/create', [\App\Http\Controllers\LeaveRequestController::class, 'create'])->name('leave-requests.create');
    Route::post('/attendance/leaves', [\App\Http\Controllers\LeaveRequestController::class, 'store'])->name('leave-requests.store');

    // Products (managers and admins)
    Route::middleware(['manager'])->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('products.sizes', ProductSizeController::class)
             ->scoped(['size' => 'id']);
        Route::resource('machines', MachineController::class);
        Route::post('machines/{machine}/toggle-maintenance', [MachineController::class, 'toggleMaintenance'])->name('machines.toggleMaintenance');
        Route::resource('materials', MaterialController::class);
    });

    // Production Orders (all authenticated users can view/create, managers can edit/delete)
    Route::get('/orders', [ProductionOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [ProductionOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [ProductionOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [ProductionOrderController::class, 'show'])->name('orders.show');
    Route::middleware(['manager'])->group(function () {
        Route::get('/orders/{order}/edit', [ProductionOrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [ProductionOrderController::class, 'update'])->name('orders.update');
        Route::delete('/orders/{order}', [ProductionOrderController::class, 'destroy'])->name('orders.destroy');
    });

    // Schedules
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/schedules/{schedule}', [ScheduleController::class, 'show'])->name('schedules.show');
    Route::middleware(['manager'])->group(function () {
        Route::get('/schedules/{schedule}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
        Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
    });

    // Auto-Scheduler actions (managers only)
    Route::middleware(['manager'])->group(function () {
        Route::post('/scheduler/run', [SchedulerController::class, 'run'])->name('scheduler.run');
        Route::post('/scheduler/schedule-one', [SchedulerController::class, 'scheduleOne'])->name('scheduler.scheduleOne');
    });

    // Admin routes (admin only)
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

});

<?php

use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\LogController as AdminLogController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mahasiswa\BookingController as MahasiswaBookingController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\ReportController as MahasiswaReportController;
use App\Http\Controllers\Mahasiswa\RoomController as MahasiswaRoomController;
use App\Http\Controllers\Pengelola\BookingController as PengelolaBookingController;
use App\Http\Controllers\Pengelola\ReportController as PengelolaReportController;
use App\Http\Controllers\Pengelola\RoomController as PengelolaRoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/availability', AvailabilityController::class)->name('availability.check');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function (): void {
        Route::get('/', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/ruangan', [MahasiswaRoomController::class, 'index'])->name('rooms.index');
        Route::get('/pemesanan', [MahasiswaBookingController::class, 'index'])->name('bookings.index');
        Route::post('/pemesanan', [MahasiswaBookingController::class, 'store'])->name('bookings.store');
        Route::delete('/pemesanan/{booking}', [MahasiswaBookingController::class, 'destroy'])->name('bookings.destroy');
        Route::get('/lapor', [MahasiswaReportController::class, 'index'])->name('reports.index');
        Route::post('/lapor', [MahasiswaReportController::class, 'store'])->name('reports.store');
    });

Route::middleware(['auth', 'role:pengelola'])
    ->prefix('pengelola')
    ->name('pengelola.')
    ->group(function (): void {
        Route::get('/', [PengelolaBookingController::class, 'index'])->name('bookings.index');
        Route::patch('/pemesanan/{booking}/approve', [PengelolaBookingController::class, 'approve'])->name('bookings.approve');
        Route::patch('/pemesanan/{booking}/reject', [PengelolaBookingController::class, 'reject'])->name('bookings.reject');
        Route::get('/ruangan', [PengelolaRoomController::class, 'index'])->name('rooms.index');
        Route::patch('/ruangan/{room}/status', [PengelolaRoomController::class, 'updateStatus'])->name('rooms.status');
        Route::get('/laporan', [PengelolaReportController::class, 'index'])->name('reports.index');
        Route::patch('/laporan/{report}/resolve', [PengelolaReportController::class, 'resolve'])->name('reports.resolve');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/ruangan', [AdminRoomController::class, 'index'])->name('rooms.index');
        Route::post('/ruangan', [AdminRoomController::class, 'store'])->name('rooms.store');
        Route::put('/ruangan/{room}', [AdminRoomController::class, 'update'])->name('rooms.update');
        Route::delete('/ruangan/{room}', [AdminRoomController::class, 'destroy'])->name('rooms.destroy');

        Route::get('/fasilitas', [AdminFacilityController::class, 'index'])->name('facilities.index');
        Route::post('/fasilitas', [AdminFacilityController::class, 'store'])->name('facilities.store');
        Route::put('/fasilitas/{facility}', [AdminFacilityController::class, 'update'])->name('facilities.update');
        Route::delete('/fasilitas/{facility}', [AdminFacilityController::class, 'destroy'])->name('facilities.destroy');

        Route::get('/log', [AdminLogController::class, 'index'])->name('logs.index');
    });

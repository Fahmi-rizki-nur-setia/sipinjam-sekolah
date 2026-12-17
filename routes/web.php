<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryLocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileSettingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Autentikasi Guest
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');
});

// Semua Route yang Membutuhkan Login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Katalog Barang
    Route::get('/catalog', [CatalogController::class, 'index'])
        ->name('catalog.index');

    Route::get('/catalog/{item}', [CatalogController::class, 'show'])
        ->name('catalog.show');

    // Peminjaman
    Route::get('/borrowings', [BorrowingController::class, 'index'])
        ->name('borrowings.index');

    Route::get('/borrowings/create', [BorrowingController::class, 'create'])
        ->name('borrowings.create');

    Route::post('/borrowings', [BorrowingController::class, 'store'])
        ->name('borrowings.store');

    Route::get('/borrowings/{borrowing}', [BorrowingController::class, 'show'])
        ->name('borrowings.show');

    Route::post('/borrowings/{borrowing}/approval', [BorrowingController::class, 'approval'])
        ->name('borrowings.approval');

    Route::post('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])
        ->name('borrowings.approve');

    Route::post('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])
        ->name('borrowings.reject');

    Route::post('/borrowings/{borrowing}/handover', [BorrowingController::class, 'handover'])
        ->name('borrowings.handover');

    Route::post('/borrowings/{borrowing}/cancel', [BorrowingController::class, 'cancel'])
        ->name('borrowings.cancel');

    // Pengembalian
    Route::get('/returns', [ReturnController::class, 'index'])
        ->name('returns.index');

    Route::get('/returns/history', [ReturnController::class, 'history'])
        ->name('returns.history');

    Route::get('/returns/create/{borrowing}', [ReturnController::class, 'create'])
        ->name('returns.create');

    Route::post('/returns/{borrowing}', [ReturnController::class, 'store'])
        ->name('returns.store');

    // Manajemen Barang (Inventaris)
    Route::resource('items', ItemController::class);

    // Kategori & Lokasi
    Route::get('/categories-locations', [CategoryLocationController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [CategoryLocationController::class, 'storeCategory'])
        ->name('categories.store');

    Route::put('/categories/{category}', [CategoryLocationController::class, 'updateCategory'])
        ->name('categories.update');

    Route::delete('/categories/{category}', [CategoryLocationController::class, 'destroyCategory'])
        ->name('categories.destroy');

    Route::post('/locations', [CategoryLocationController::class, 'storeLocation'])
        ->name('locations.store');

    Route::put('/locations/{location}', [CategoryLocationController::class, 'updateLocation'])
        ->name('locations.update');

    Route::delete('/locations/{location}', [CategoryLocationController::class, 'destroyLocation'])
        ->name('locations.destroy');

    // Manajemen Pengguna
    Route::resource('users', UserController::class);

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])
        ->name('reports.pdf');

    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])
        ->name('reports.excel');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

    // Profil & Pengaturan
    Route::get('/profile', [ProfileSettingController::class, 'profile'])
        ->name('profile.index');

    Route::put('/profile', [ProfileSettingController::class, 'updateProfile'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileSettingController::class, 'updatePassword'])
        ->name('profile.password');

    Route::get('/settings', [ProfileSettingController::class, 'settings'])
        ->name('settings.index');

    Route::put('/settings', [ProfileSettingController::class, 'updateSettings'])
        ->name('settings.update');

    // Audit Log
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');

});

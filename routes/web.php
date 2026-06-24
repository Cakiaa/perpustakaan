<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OpacController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShelfController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// OPAC (Public)
Route::get('/', [OpacController::class, 'index'])->name('opac.index');
Route::get('/katalog/{book}', [OpacController::class, 'show'])->name('opac.show');

// Admin Area
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard — semua role bisa akses
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile — semua role bisa akses
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Laporan — super_admin, petugas, kepala_sekolah
    Route::middleware(['role:super_admin|petugas|kepala_sekolah'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('/borrowings', [ReportController::class, 'borrowings'])->name('borrowings');
        Route::get('/books', [ReportController::class, 'books'])->name('books');
        Route::get('/members', [ReportController::class, 'members'])->name('members');
        Route::get('/fines', [ReportController::class, 'fines'])->name('fines');
    });

    // Operasional — super_admin & petugas
    Route::middleware(['role:super_admin|petugas'])->group(function () {

        // Books
        Route::resource('books', BookController::class);

        // Members
        Route::resource('members', MemberController::class);
        Route::get('/members/{member}/card', [MemberController::class, 'card'])->name('members.card');

        // Borrowings
        Route::resource('borrowings', BorrowingController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('/borrowings/search/member', [BorrowingController::class, 'searchMember'])->name('borrowings.search-member');
        Route::get('/borrowings/search/book', [BorrowingController::class, 'searchBook'])->name('borrowings.search-book');

        // Returns
        Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
        Route::get('/returns/create', [ReturnController::class, 'create'])->name('returns.create');
        Route::post('/returns', [ReturnController::class, 'store'])->name('returns.store');
        Route::get('/returns/{return}', [ReturnController::class, 'show'])->name('returns.show');
        Route::get('/returns/search/borrowing', [ReturnController::class, 'searchBorrowing'])->name('returns.search-borrowing');
        Route::post('/fines/{fine}/pay', [ReturnController::class, 'payFine'])->name('fines.pay');
        Route::post('/fines/{fine}/waive', [ReturnController::class, 'waiveFine'])->name('fines.waive');

        // Reservations
        Route::resource('reservations', ReservationController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('/reservations/{reservation}/approve', [ReservationController::class, 'approve'])->name('reservations.approve');
        Route::post('/reservations/{reservation}/reject', [ReservationController::class, 'reject'])->name('reservations.reject');
        Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

        // Categories
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);

        // Shelves
        Route::resource('shelves', ShelfController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    // Administrasi — hanya super_admin
    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');
    });
});

Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');

require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FineController as AdminFineController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;

Route::middleware('auth')->group(function () {
    Route::get('/buku', [BookController::class, 'index'])->name('books.index');
    Route::get('/buku/{book}', [BookController::class, 'show'])->name('books.show');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{book}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/keranjang/{book}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/peminjaman', [LoanController::class, 'index'])->name('loans.index');
    Route::post('/peminjaman', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/peminjaman/{loan}', [LoanController::class, 'show'])->name('loans.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', AdminCategoryController::class)->except(['show', 'create']);
    Route::resource('books', AdminBookController::class)->except(['show']);
    
    Route::get('/peminjaman', [AdminLoanController::class, 'index'])->name('loans.index');
    Route::get('/peminjaman/{loan}', [AdminLoanController::class, 'show'])->name('loans.show');
    Route::post('/peminjaman/{loan}/kembali', [AdminLoanController::class, 'processReturn'])->name('loans.return');

    Route::get('/denda', [AdminFineController::class, 'index'])->name('fines.index');
    Route::patch('/denda/{fine}/lunas', [AdminFineController::class, 'pay'])->name('fines.pay');

    Route::get('/anggota', [AdminMemberController::class, 'index'])->name('members.index');
    Route::patch('/anggota/{user}/status', [AdminMemberController::class, 'toggle'])->name('members.toggle');
});
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

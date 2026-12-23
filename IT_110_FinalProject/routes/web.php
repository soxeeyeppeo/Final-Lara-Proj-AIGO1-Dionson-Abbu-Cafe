<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Books: Admin and Staff can view, add, and edit.
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');

    // Borrowings: Admin and Staff can view, add, and edit.
    Route::resource('borrowings', BorrowingController::class)->except('destroy');
    Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'markReturned'])->name('borrowings.return');
    Route::patch('/borrowings/{borrowing}/fine', [BorrowingController::class, 'payFine'])->name('borrowings.fine.pay');

    // Members: Admin and Staff can view, add, and edit.
    Route::resource('members', MemberController::class)->except('destroy');

    // Only Admin can delete records and manage user accounts.
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::put('/users/{user}/password', [UserController::class, 'updatePassword'])->name('users.password.update');

        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
        Route::delete('/borrowings/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');
        Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    });
});

require __DIR__.'/auth.php';

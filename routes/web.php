<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PeminjamanController;
use App\Models\Book;
use App\Models\Member;
use App\Models\Peminjaman;

Route::get('/books', function () {
    /** @var \App\Models\Member $member */
    $member = auth()->user();
    if ($member->role !== 'admin') {
        return redirect('/dashboard')->with('error', 'Akses hanya untuk admin.');
    }
    $books = Book::where('stock', '>', 0)->get();
    return view('books.index', compact('books'));
})->middleware('auth')->name('books.index');

Route::middleware('auth')->group(function () {
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::get('/members', function () {
        /** @var \App\Models\Member $member */
        $member = auth()->user();
        if ($member->role !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses hanya untuk admin.');
        }
        $members = Member::all();
        return view('members.index', compact('members'));
    })->name('members.index');

    Route::post('/members', [MemberController::class, 'store'])->name('members.store');

    Route::get('/peminjaman', function () {
        /** @var \App\Models\Member $member */
        $member = auth()->user();
        if ($member->role !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses hanya untuk admin.');
        }
        $peminjaman = Peminjaman::with(['book', 'member'])->get();
        return view('peminjaman.index', compact('peminjaman'));
    })->name('peminjaman.index');

    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::post('/peminjaman/{peminjaman}/return', [PeminjamanController::class, 'returnBook'])->name('peminjaman.return');

    Route::get('/member/peminjaman', function () {
        /** @var \App\Models\Member $member */
        $member = auth()->user();
        if ($member->role !== 'member') {
            return redirect('/dashboard')->with('error', 'Akses hanya untuk member.');
        }
        $peminjaman = Peminjaman::with('book')->where('member_id', $member->id)->get();
        return view('peminjaman.member', compact('peminjaman', 'member'));
    })->name('member.peminjaman');
});

Route::get('/dashboard', function () {
    /** @var \App\Models\Member $member */
    $member = auth()->user();

    if ($member->role === 'admin') {
        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $totalPeminjaman = Peminjaman::count();
        return view('dashboard.admin', compact('totalBooks', 'totalMembers', 'totalPeminjaman', 'member'));
    }

    if ($member->role === 'member') {
        $books = Book::where('stock', '>', 0)->get();
        $peminjaman = Peminjaman::with('book')->where('member_id', $member->id)->get();
        return view('dashboard.member', compact('books', 'peminjaman', 'member'));
    }
})->middleware('auth')->name('dashboard');

// Proses register & login
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman form
Route::view('/register-form', 'register');
Route::view('/login-form', 'login');

Route::get('/', function () {
    return view('welcome');
});
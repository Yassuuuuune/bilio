<?php

use App\Http\Controllers\ProfileController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::view("/", "index")->name("index");
Route::view("/about", "about")->name("about");
Route::view("/contact", "contact")->name("contact");
Route::get("/books", function () {
    $books = Book::paginate(5);
    return view("books", [
        "books" => $books
    ]);
})->name("books");

Route::resource("book", BookController::class);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

<?php

use App\Models\Category;
use App\Models\Tag;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Models\Book;

Route::view("/", "index")->name("index");
Route::view("/about", "about")->name("about");
Route::view("/contact", "contact")->name("contact");
Route::get("/books", function (Request $request) {
    $books = Book::query();
    
    $order = match($request->input('sort_by')) {
        "date" =>"created_at",
        "prix" => "prix",
        "titre" => "designation",
        default => null,
    };

    if ($order) {
        $books->orderBy($order);
    }

    return view("books", [
        "books" => $books->paginate(5)->withQueryString(),
        "categories" => Category::all(),
        "tags" => Tag::all(),
        "types" => Type::all()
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

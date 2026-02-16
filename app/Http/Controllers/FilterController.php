<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Type;

class FilterController extends Controller
{
    public function __invoke(Request $request): mixed
    {
        $books = Book::query()->with("category");

        if ($request->input("category")) {
            $books->whereHas("category", function ($query) use ($request) {
                $query->where("name", $request->input("category"));
            });
        }

        $order = match ($request->input("sort_by")) {
            "date" => "created_at",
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
            "types" => Type::all(),
        ]);
    }
}

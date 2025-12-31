<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Log;

class BookApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        return response()->json($books);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "designation" => "required|string|max:255",
            "type" => "required|string|max:255",
            "langue" => "required|string|max:255",
            "editeur" => "required|string|max:255",
            "auteur" => "required|string|max:255",
            "categorie" => "required|string|max:255",
            "prix" => "required|numeric",
            "description" => "required|string",
            "cover" => "nullable|file|image|mimes:jpeg,png,jpg,svg|max:2048",
        ]);

        if ($request->hasFile("cover")) {
            $coverName =
                time() . "_" . $request->file("cover")->getClientOriginalName();
            $request->file("cover")->move(public_path("covers"), $coverName);
        } else {
            $coverName = "no_cover.jpg";
        }

        $book = Book::create([
            "designation" => $request->designation,
            "type" => $request->type,
            "langue" => $request->langue,
            "editeur" => $request->editeur,
            "auteur" => $request->auteur,
            "prix" => $request->prix,
            "cagtegorie" => $request->categorie,
            "description" => $request->description,
            "cover" => $coverName,
        ]);

        Log::info("new book was created", ["id" => $book->id]);

        return response()->json([
            "message" => "$request->designation book was created successfully",
            "book" => $book,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return response()->json($book);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            "designation" => "required|string|max:255",
            "type" => "required|string|max:255",
            "langue" => "required|string|max:255",
            "editeur" => "required|string|max:255",
            "auteur" => "required|string|max:255",
            "categorie" => "required|string|max:255",
            "prix" => "required|numeric",
            "description" => "required|string",
            "cover" => "nullable|file|image|mimes:jpeg,png,jpg,svg|max:2048",
        ]);

        if ($request->hasFile("cover")) {
            if ($book->cover !== "no_cover.jpg") {
                unlink(public_path("covers/") . $book->cover);
            }
            $coverName =
                time() . "_" . $request->file("cover")->getClientOriginalName();
            $request->file("cover")->move(public_path("covers"), $coverName);
        } else {
            $coverName = $book->cover;
        }

        $book->update([
            "designation" => $request->designation,
            "type" => $request->type,
            "langue" => $request->langue,
            "editeur" => $request->editeur,
            "auteur" => $request->auteur,
            "categorie" => $request->categorie,
            "prix" => $request->prix,
            "description" => $request->description,
            "cover" => $coverName,
        ]);
        
        Log::info("a book was updated", ["id" => $book->id]);

        return response()->json([
            "message" => "$request->designation updated successfully",
            "book" => $book,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        if ($book->cover !== "no_cover.jpg") {
            unlink(public_path("covers/") . $book->cover);
        }
        $book->delete();

        Log::info("a book was deleted", ["id" => $book->id]);

        return response()->json(["message" => "$book->designation deleted successully"]);
    }
}

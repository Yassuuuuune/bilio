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
        ]);

        $book = new Book();
        $book->designation =  $request->input("designation");
        $book->type = $request->input("type");
        $book->langue = $request->input("langue");
        $book->editeur = $request->input("editeur");
        $book->auteur = $request->input("auteur");
        $book->category_id = $request->input("categorie");
        $book->prix = $request->input("prix");
        $book->description = $request->input("description");
        $book->save();

        Log::info("new book was created", ["id" => $book->id]);

        return response()->json([
            "message" => "$request->designation book was created successfully",
            "book" => $book,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(["message" => "book not found"], 404);
        }
        return response()->json($book);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(["message" => "book not found"], 404);
        }
        $request->validate([
            "designation" => "required|string|max:255",
            "type" => "required|string|max:255",
            "langue" => "required|string|max:255",
            "editeur" => "required|string|max:255",
            "auteur" => "required|string|max:255",
            "categorie" => "required|string|max:255",
            "prix" => "required|numeric",
            "description" => "required|string",
        ]);
        
        $book->designation =  $request->input("designation");
        $book->type = $request->input("type");
        $book->langue = $request->input("langue");
        $book->editeur = $request->input("editeur");
        $book->auteur = $request->input("auteur");
        $book->category_id = $request->input("categorie");
        $book->prix = $request->input("prix");
        $book->description = $request->input("description");
        $book->save();
        
        Log::info("a book was updated", ["id" => $book->id]);

        return response()->json([
            "message" => "$request->designation updated successfully",
            "book" => $book,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(["message" => "book not found"], 404);
        }
        if ($book->cover !== "no_cover.jpg") {
            unlink(public_path("covers/") . $book->cover);
        }
        $book->delete();

        Log::info("a book was deleted", ["id" => $book->id]);

        return response()->json(["message" => "$book->designation deleted successully"]);
    }
}

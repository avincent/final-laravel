<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    //
     public function index()
    {
       //  $books = Book::all(); // fetch all books from database
        $books = DB::table('books')
        ->orderBy('amount', 'DESC')
        ->get();
        return view('books.index', compact('books'));
    }
    public function update(Request $request, Book $book)
    {
        $book->update($request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stocks' => 'nullable|integer',
            'amount' => 'nullable|numeric',
        ]));

        return redirect()->back()->with('success', 'Book updated successfully!');
    }

    public function createBook()
{
    return "view('books.create')";
}

public function create()
    {
          return view('books.create');
     }
}

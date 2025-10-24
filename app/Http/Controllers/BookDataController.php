<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function mycomponent(Request $request){
         return view('books.mycomponent');

    }
     public function index()
    {
       //  $books = Book::all(); // fetch all books from database
        $books = DB::table('books')
        ->orderBy('amount', 'DESC')
        ->get();
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $title = $request->input('title');
        $description = $request->input('description');
        $stocks = $request->input('stocks');
        $amount = $request->input('amount');

        DB::table('books')->insert([
            'title' => $title,
            'description' => $description,
            'stocks' => $stocks,
            'amount' => $amount,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->back()->with('success', 'Book created successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */

public function update(Request $request, $id)
{
    try {
        // Validate request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stocks' => 'nullable|integer|min:0',
            'amount' => 'nullable|numeric|min:0',
        ]);
        echo "id: " . $id;

        // Update using Query Builder to match your other methods
        DB::table('books')
            ->where('id', $id)
            ->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'stocks' => $validated['stocks'],
                'amount' => $validated['amount'],
                'updated_at' => now()
            ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Book updated successfully!'
            ]);
        }

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully!');

    } catch (\Exception $e) {
        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update book.'
            ], 500);
        }

        return redirect()->back()
            ->withInput()
            ->withErrors(['error' => 'Failed to update book.']);
    }
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $deleted = DB::table('books')->where('id', $id)->delete();

            if ($deleted === 0) {
                if (request()->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Book not found.'], 404);
                }
                return redirect()->route('books.index')->withErrors(['error' => 'Book not found.']);
            }

            if (request()->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Book deleted successfully.']);
            }

            return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete book.'], 500);
            }
            return redirect()->back()->withErrors(['error' => 'Failed to delete book.']);
        }
    }
}

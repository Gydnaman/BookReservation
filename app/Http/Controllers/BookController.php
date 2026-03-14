<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $books = Book::paginate(5);

        if ($request->ajax()) {
            return view('books.partials.search_results', compact('books'))->render();
        }

        return view('books.index', compact('books'));
    }

    public function search(Request $request)
    {
        $query = Book::query();
        if ($request->has('q') && $request->q != '') {
            $searchTerm = '%' . $request->q . '%';
            $query->where('name', 'LIKE', $searchTerm)
                ->orWhere('author', 'LIKE', $searchTerm)
                ->orWhere('isbn', 'LIKE', $searchTerm);
        }
        $books = $query->paginate(5);

        if ($request->ajax()) {
            return view('books.partials.search_results', compact('books'))->render();
        }

        return view('books.index', compact('books'));
    }

    public function advancedSearch(Request $request)
    {
        $query = Book::query();
        $hasSearch = false;

        if ($request->filled('name')) {
            $query->where('name', 'LIKE', '%' . $request->name . '%');
            $hasSearch = true;
        }
        if ($request->filled('author')) {
            $query->where('author', 'LIKE', '%' . $request->author . '%');
            $hasSearch = true;
        }
        if ($request->filled('isbn')) {
            $query->where('isbn', 'LIKE', '%' . $request->isbn . '%');
            $hasSearch = true;
        }

        $books = $hasSearch ? $query->paginate(5) : collect([]);

        return view('books.advanced_search', compact('books', 'hasSearch'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::find($id);
        return view('books.show', compact('book'));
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

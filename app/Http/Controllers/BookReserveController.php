<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookReserve;

class BookReserveController extends Controller
{
    public function __construct()
    {
        // Enforce user authentication for all BookReserve module actions
        $this->middleware('auth');
    }

    public function index()
    {
        $reserves = BookReserve::latest()->get();
        return view('book_reserve.index', compact('reserves'));
    }

    public function create()
    {
        return view('book_reserve.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|alpha_num|min:6',
            'phone' => 'required|digits:8',
            'email' => 'required|email',
            'item_name' => 'required|string|min:6',
            'pickup_date' => 'required|date',
        ]);

        BookReserve::create($validatedData);

        return redirect()->route('reserve.index')->with('success', 'Book reserve requested successfully!');
    }
}

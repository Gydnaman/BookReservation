<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class WelcomeController extends Controller
{
    public function index()
    {
        // Fetch 3 random books from the database
        $randomBooks = Book::inRandomOrder()->take(3)->get();

        return view('welcome', compact('randomBooks'));
    }
}

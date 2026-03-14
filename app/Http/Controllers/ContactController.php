<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $stores = Contact::all();
        // The three photos exist in public/Images/photos
        $photos = ['bookstore.jpg', 'reading.jpg', 'shop.jpg'];

        return view('stores.index', compact('stores', 'photos'));
    }
}

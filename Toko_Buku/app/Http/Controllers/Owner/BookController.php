<?php

namespace App\Http\Controllers\owner;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function showBook() 
    {
        $book = Book::all();
        return view('owner', compact('book'));
    }
}

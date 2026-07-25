<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class PerpustakaanController extends Controller
{
   public function index()
    {
        $books = Book::latest()->get();

        return view('perpustakaan.index', compact('books'));
    }
}

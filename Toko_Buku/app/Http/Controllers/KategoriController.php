<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function from() 
    {
        $kategori = kategori::all();
        return view('kategoris.kategori', compact('kategori'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        return view('kasir.dashboard');
    }
    public function dashboard()
{
    return view('kasir.dashboard');
}
public function kategori()
{
    return view('kasir.kategori');
    $kategori = \App\Models\Kategori::all();
    return view('kasir.kategori', compact('kategori'));
}

public function transaksi()
{
    return view('kasir.transaksi');
}

}

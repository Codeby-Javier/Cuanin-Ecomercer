<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::orderBy('nama')->get();
        return view('kategori.index', compact('kategori'));
    }

    public function show(string $slug, Request $request)
    {
        $kategori = Kategori::where('slug', $slug)->firstOrFail();
        $produk = $kategori->produk()->with('images')->latest()->paginate(20)->withQueryString();
        return view('kategori.show', compact('kategori', 'produk'));
    }
}



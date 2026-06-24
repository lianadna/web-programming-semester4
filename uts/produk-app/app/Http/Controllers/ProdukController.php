<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::orderBy('harga', 'desc')->get();
        $jumlah = Produk::count(); // jumlah data

        return view('produk.index', compact('produks', 'jumlah'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric'
        ]);

        Produk::create($request->all());

        return redirect('/produk');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Barang;

class Barang_controller extends Controller
{
    //
    public function index(){
        $barangs = Barang::getAllData();
        return view("Barang.manajemen_barang",compact('barangs'));
    }

    public function store(Request $r){
        $r->validate(
            [
            'nama_barang'=>'required',
            'merek'=>'required',
            'harga'=>'required|numeric',
            'stock'=>'required|numeric',
            'gambar'=>'image|mimes:jpg,jpeg,png|max:2408'
            ]
            );
            Barang::simpanData($r);
            return back()->with('success','Data barang baru berhasil ditambahkan.');
    }

    public function update(Request $ru, $id){
        Barang::updateData($ru, $id);
        return back()->with('success','Data barang berhasil diupdate.');
    }

    public function delete($id){
        Barang::hapusData($id);
        return back()->with('success','Data barang berhasil dihapus.');
    }

}

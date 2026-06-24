<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Barang extends Model
{
    //
    protected $fillable = ['nama_barang','merek', 'harga','stock','gambar'];

    public static function getAllData(){
        return self::latest()->get();
    }

    public static function simpanData($request){
        $path =null;
        if($request->hasFile('gambar')){
            $path = $request->file('gambar')->store('barang','public');
        }

        return self::create(
            [
                'nama_barang' => $request->nama_barang,
                'merek'=> $request->merek, 
                'harga'=> $request->harga,
                'stock'=> $request->stock,
                'gambar'=> $path
            ]
        );
    }

    public static function updateData($request, $id){
        $barang = self::findOrFail($id); //cari dulu posisi data barang lama yang mau diupdate

        if($request->hasFile('gambar')){//kalau ada upload image baru
            if($barang->gambar){
                Storage::disk('public')->delete($barang->gambar);
            }
            $barang->gambar = $request->file('gambar')->store('barang','public');
        }

        $barang->nama_barang = $request->nama_barang;
        $barang->merek = $request->merek;
        $barang->harga = $request->harga;
        $barang->stock = $request->stock;

        return $barang->save();
    }

    public static function hapusData($id){
        $barang = self::findOrFail($id);
        if($barang->gambar){
            Storage::disk('public')->delete($barang->gambar);
        }
        return $barang->delete();
    }
}

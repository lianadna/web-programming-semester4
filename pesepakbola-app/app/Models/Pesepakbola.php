<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pesepakbola extends Model
{
    protected $fillable = ['nama','tanggal_lahir',
                            'jenis_kelamin','benua','foto'];
    
    public static function getAll(){
        return self::latest()->get();
    }

    public static function simpanData($request){
        $path = null;
        if($request->hasFile('foto')){
            $path = $request->file('foto')->store('pesepakbola','public');
        }
        return self::create(
            [
            'nama'=>$request->nama,
            'tanggal_lahir'=>$request->tanggal_lahir,
            'jenis_kelamin'=>$request->jenis_kelamin,
            'benua'=>$request->benua,
            'foto'=>$path 
            ]
            );
    }

    public static function updateData($request, $id){
        $recordTarget = self::findOrFail($id);

        if($request->hasFile('foto')){
            if($recordTarget->foto){
                Storage::disk('public')->delete($recordTarget->foto);
            }
            $recordTarget->foto = $request->file('foto')->store('pesepakbola','public');
        }

        $recordTarget->nama = $request->nama;
        $recordTarget->tanggal_lahir = $request->tanggal_lahir;
        $recordTarget->jenis_kelamin = $request->jenis_kelamin;
        $recordTarget->benua = $request->benua;

        return $recordTarget->save();
    }

    public static function hapusData($id){
        $recordTarget = self::findOrFail($id);
        if($recordTarget->foto){
            Storage::disk('public')->delete($recordTarget->foto);
        }
        return $recordTarget->delete();
    } 
}

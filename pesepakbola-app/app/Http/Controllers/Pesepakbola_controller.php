<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesepakbola;

class Pesepakbola_controller extends Controller
{
    public function index(){
        $data = Pesepakbola::getAll();
        return view('pesepakbola.home',compact('data'));
    }

    public function store(Request $r){
        $r->validate(
            ['nama'=>'required',
             'tanggal_lahir'=>'required|date',
             'jenis_kelamin'=>'required',
             'benua'=>'required',
             'foto'=>'image|mimes:jpg,jpeg,png|max:2048'   
            ]
        );

        Pesepakbola::simpanData($r);
        return back()->with('success','Data pemain baru berhasil disimpan');
    }


    public function update(Request $r, $id){
        Pesepakbola::updateData($r,$id);
        return back()->with('success','Data pemain telah berhasil diperbaharui');
    }

    public function delete($id){
        Pesepakbola::hapusData($id);
         return back()->with('success','Data pemain telah berhasil dihapus');
    }
}

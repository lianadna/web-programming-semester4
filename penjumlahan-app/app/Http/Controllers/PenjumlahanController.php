<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class PenjumlahanController extends Controller
{
    
    public function index(){
        $dataKirim = Transaksi::getAll();
        return view('hal01', compact('dataKirim'));
    }

    public function hitung(Request $r){
        $a = $r->bil1;
        $b = $r->bil2;

        
        Transaksi::simpanTransaksi($a,$b);
        
        $dataKirim = Transaksi::getAll();
        $hasil = $a +$b;
        return view('hal01', compact('hasil','dataKirim'));

    }
}

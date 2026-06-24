<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    //properti
    protected $fillable=['bil01','bil02'];

    public static function simpanTransaksi($a, $b){
        return self::create(['bil01'=> $a,'bil02'=> $b]);
    }

    public static function getAll(){
        return self::orderBy('id','desc')->get();
    }
}

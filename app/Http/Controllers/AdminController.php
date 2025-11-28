<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(){
        return view('adminn.dashboard'); 
    }


    public function penjualan(){
        $penjualan = DB::select('SELECT * FROM PENJUALAN_VU');
        return view('adminn.penjualan', compact('penjualan'));
    }

    public function pengadaan(){
        $pengadaan = DB::select('SELECT * FROM PENGADAAN_VU');
        return view('adminn.pengadaan', compact('pengadaan'));
    }

    public function penerimaan(){
        $penerimaan = DB::select('SELECT * FROM PENERIMAAN_VU');
        return view('adminn.penerimaan', compact('penerimaan'));
    }

    public function retur(){
        $retur = DB::select('SELECT * FROM RET_VU');
        return view('adminn.retur', compact('retur'));
    }

    public function stok(){
        $stok = DB::select('SELECT * FROM KARTU_VU');
        return view('adminn.stok', compact('stok'));
    }


}

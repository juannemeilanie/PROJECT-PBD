<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function index(){
        $stok = DB::select('SELECT ks.*, b.nama FROM kartu_stok ks 
                            JOIN barang b ON ks.idbarang = b.idbarang
                            ORDER BY ks.created_at DESC');
        return view('superadmin.stok.stok', compact('stok'));
    }

    public function show($id)
    {
        $stok = DB::select('SELECT * FROM KARTU_STOK WHERE idkartu_stok = ?', [$id]);
        $stok = $stok ? $stok[0] : null;

        if (!$stok) {
            return redirect()->route('superadmin.stok')->with('error', 'Data stok tidak ditemukan.');
        }

        return view('superadmin.stok.show', compact('stok'));
    }

}

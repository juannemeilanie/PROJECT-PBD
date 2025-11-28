<?php

namespace App\Http\Controllers\superadmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class MarginController extends Controller
{
    public function index(Request $request){
         $status = $request->query('status');
        
        if ($status == 'semua'){
            $margin = DB::select('SELECT * FROM MP_VU');
        }elseif($status == 'nonaktif'){
            $margin = DB::select('SELECT * FROM MP_VU
                                    WHERE status = 0');
        }else {
            $margin = DB::select('SELECT * FROM MP1_VU');   
        }
        return view('superadmin.margin.margin', ['margin'=> $margin, 'status'=> $status]);
    }

    public function create(){
        $users = DB::select('SELECT * FROM user');
        return view('superadmin.margin.tambah', compact('users'));
    }

        public function store(Request $request){
        $now = now();
        $iduser = $request->input('iduser');
        $persen = $request->input('persen');
        $status = 1;

        DB::insert('INSERT INTO margin_penjualan (created_at, persen, status, iduser, updated_at ) VALUES (?, ?, ?, ?, ?)', [$now, $persen, $status, $iduser, $now]);

        return redirect()->route('superadmin.margin.index')->with('success', 'Margin berhasil ditambahkan.');
    }

    public function edit($id){
        $vendor = DB::select('SELECT * FROM vendor WHERE idvendor = ?', [$id]);
        $vendor = $vendor ? $vendor[0] : null;
        return view('superadmin.margin.edit', compact('margin'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'nama_vendor' => 'required',
            'badan_hukum' => 'required',
            'status' => 'required',
        ]);
        DB::update('UPDATE vendor SET nama_vendor = ?, badan_hukum = ?, status = ? WHERE idvendor = ?', [
            $request->input('nama_vendor'),
            $request->input('badan_hukum'),
            $request->input('status'),
            $id
        ]);
        return redirect()->route('superadmin.vendor.index')->with('success', 'Vendor berhasil diperbarui.');
    }

    public function destroy($id){
        DB::delete('DELETE FROM vendor WHERE idvendor = ?', [$id]);
        return redirect()->route('superadmin.vendor.index')->with('success', 'Vendor berhasil dihapus.');
    }
}

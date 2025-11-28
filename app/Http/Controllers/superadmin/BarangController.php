<?php

namespace App\Http\Controllers\superadmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class BarangController extends Controller
{
    public function index(Request $request){
        $status = $request->query('status');
        
        if ($status == 'semua'){
            $barang = DB::select('SELECT * FROM BR_VU');
        }elseif($status == 'nonaktif'){
            $barang = DB::select('SELECT * FROM BR_VU
                                    WHERE status = 0');
        }else {
            $barang = DB::select('SELECT * FROM BR1_VU');   
        }

        return view('superadmin.barang.databarang', ['barang' => $barang, 'status' => $status]);
    }

    public function create(){
        $satuan = DB::select('SELECT * FROM satuan');
        return view('superadmin.barang.tambah', compact('satuan'));
    }

    public function store(Request $request){
        $jenis = $request->input('jenis');
        $nama = $request->input('nama');
        $idsatuan = $request->input('idsatuan');
        $harga = $request->input('harga');

        $status = 1;
        DB::insert('INSERT INTO barang (jenis, nama, idsatuan, status, harga) VALUES (?, ?, ?, ?, ?)', [$jenis, $nama, $idsatuan, $status, $harga]);

        return redirect()->route('superadmin.barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id){
        $barang = DB::select('SELECT * FROM barang WHERE idbarang = ?', [$id]);
        $barang = $barang ? $barang[0] : null;

        $satuan = DB::select('SELECT * FROM satuan');

        return view('superadmin.barang.edit', compact('barang', 'satuan'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'jenis' => 'required',
            'nama' => 'required',
            'idsatuan' => 'required',
            'status' => 'required',
            'harga' => 'required',
        ]);
        DB::update('UPDATE barang SET jenis = ?, nama = ?, idsatuan = ?,  status = ?, harga = ?,  WHERE idbarang = ?', [
            $request->input('jenis'),
            $request->input('nama'),
            $request->input('idsatuan'),
            $request->input('status'),
            $request->input('harga'),
            $id
        ]);
        return redirect()->route('superadmin.barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy($id){
        DB::delete('DELETE FROM barang WHERE idbarang= ?', [$id]);
        return redirect()->route('superadmin.barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}

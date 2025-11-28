<?php

namespace App\Http\Controllers\superadmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class SatuanController extends Controller
{
    public function index(Request $request){
        $status = $request->query('status');

        if ($status == 'semua') {
            $satuan = DB::select('SELECT * FROM ST_VU');
        } elseif ($status == 'nonaktif') {
            $satuan = DB::select('SELECT * FROM ST_VU WHERE status = 0');
        }else {
            $satuan = DB::select('SELECT * FROM ST1_VU');            
        }

        return view('superadmin.satuan.satuan', compact('satuan'));
    }

    public function create(){
        return view('superadmin.satuan.tambah');
    }

    public function store(Request $request){
        $nama_satuan = $request->input('nama_satuan');
        $status = 1;

        DB::insert('INSERT INTO SATUAN (nama_satuan, status) VALUES (?, ?)', [$nama_satuan, $status]);

        return redirect()->route('superadmin.satuan.index')->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function edit($id){
        $satuan = DB::select('SELECT * FROM satuan WHERE idsatuan = ?', [$id]);
        $satuan = $satuan ? $satuan[0] : null;
        return view('superadmin.satuan.edit', compact('satuan'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'nama_satuan' => 'required',
            'status' => 'required',
        ]);
        DB::update('UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?', [
            $request->input('nama_satuan'),
            $request->input('status'),
            $id
        ]);
        return redirect()->route('superadmin.satuan.index')->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy($id){
        DB::delete('DELETE FROM satuan WHERE idsatuan = ?', [$id]);
        return redirect()->route('superadmin.satuan.index')->with('success', 'Satuan berhasil dihapus.');
    }   
}

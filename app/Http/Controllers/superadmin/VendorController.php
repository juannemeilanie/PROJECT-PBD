<?php

namespace App\Http\Controllers\superadmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class VendorController extends Controller
{
    public function index(Request $request){
    $status = $request->query('status');
        
        if ($status == 'semua') {
            $vendor = DB::select('SELECT * FROM VN_VU');
        } elseif ($status == 'nonaktif') {
            $vendor = DB::select('SELECT * FROM VN_VU WHERE status = 0');
        }else {
            $vendor = DB::select('SELECT * FROM VN1_VU');            
        }
        return view('superadmin.vendor.vendor', compact('vendor'));
    }

    public function create(){
        return view('superadmin.vendor.tambahvendor');
    }

    public function store(Request $request){
        $nama_vendor = $request->input('nama_vendor');
        $badan_hukum = $request->input('badan_hukum');
        $status = $request->input('status');

        DB::insert('INSERT INTO VENDOR (nama_vendor, badan_hukum, status) VALUES (?, ?, ?)', [$nama_vendor, $badan_hukum, $status]);

        return redirect()->route('superadmin.vendor.index')->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function edit($id){
        $vendor = DB::select('SELECT * FROM vendor WHERE idvendor = ?', [$id]);
        $vendor = $vendor ? $vendor[0] : null;
        return view('superadmin.vendor.editvendor', compact('vendor'));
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

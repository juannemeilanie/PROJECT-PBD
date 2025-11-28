<?php

namespace App\Http\Controllers\superadmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PenjualanController extends Controller
{
    public function index(){
        $penjualan = DB::select('SELECT p.*, m.persen, u.username AS nama 
                                FROM penjualan p
                                JOIN margin_penjualan m 
                                ON p.idmargin_penjualan = m.idmargin_penjualan
                                JOIN user u ON p.iduser = u.iduser
                                ORDER BY p.created_at DESC');

        $detail = DB::select('
            SELECT dp.*, b.nama 
            FROM detail_penjualan dp 
            JOIN barang b ON dp.idbarang = b.idbarang
        ');

        $groupDetail = [];
        foreach ($detail as $d) {
            $groupDetail[$d->penjualan_idpenjualan][] = $d;
        }

        return view('superadmin.penjualan.penjualan', ['penjualan' => $penjualan, 'groupDetail' => $groupDetail]);

    }

    public function create(Request $request){
        $margin = DB::select('SELECT * FROM margin_penjualan WHERE iduser = 101 AND status = 1');
        $selectedMargin = $margin ? $margin[0] : null;
     // Ambil barang yang ada stoknya
        $barang = DB::select('
        SELECT 
            b.*,
            s.nama_satuan,
            COALESCE(
                (SELECT stock FROM kartu_stok WHERE idbarang = b.idbarang ORDER BY created_at DESC, idkartu_stok DESC LIMIT 1), 
                0
            ) AS stok_tersedia
        FROM barang b
        JOIN satuan s ON b.idsatuan = s.idsatuan
        HAVING stok_tersedia > 0
    ');

        
        $idbarang = $request->query('idbarang');
        $selectedBarang = [];
        
        if ($idbarang && is_array($idbarang)) {
            foreach ($idbarang as $id) {
                $brg = DB::select('SELECT * FROM barang WHERE idbarang = ?', [$id]);
                if ($brg) {
                    $selectedBarang[] = $brg[0];
                }
            }
        }

        return view('superadmin.penjualan.tambah', compact('margin', 'selectedMargin', 'selectedBarang', 'barang'));
    }
    
    public function store(Request $request){
        DB::beginTransaction();
        
        try {
            $now = now();
            $user = session('user');
            
            if (!$user) {
                return redirect()->route('login')->withErrors(['login' => 'Session user tidak ditemukan, silakan login ulang.']);
            }
            
            $userId = $user->iduser;

            // Validasi
            $request->validate([
                'idmargin_penjualan' => 'required|exists:margin_penjualan,idmargin_penjualan',
                'details' => 'required|array|min:1',
                'details.*.idbarang' => 'required|exists:barang,idbarang',
                'details.*.harga_beli' => 'required|numeric|min:0',
                'details.*.jumlah' => 'required|numeric|min:1'
            ]);

            // Insert penjualan
            DB::insert('INSERT INTO penjualan (created_at, iduser, idmargin_penjualan, subtotal_nilai, ppn, total_nilai) 
                VALUES (?, ?, ?, ?, ?, ?)', [$now, $userId, $request->idmargin_penjualan, 0, 0, 0]);

            $idpenjualan = DB::getPdo()->lastInsertId();

            // Gunakan stored procedure untuk insert detail
            $subtotal_nilai = 0;
            foreach ($request->details as $detail) {
                if ($detail['jumlah'] > 0) {
                    // Call stored procedure tambahDetailpenjualan
                    DB::statement('CALL tambahDetailpenjualan(?, ?, ?, ?)', [
                        $idpenjualan,
                        $detail['idbarang'],
                        $detail['harga_beli'],
                        $detail['jumlah']
                    ]);
                    
                    // Hitung subtotal untuk update penjualan
                    $margin = DB::select('SELECT persen FROM margin_penjualan WHERE idmargin_penjualan = ?', [$request->idmargin_penjualan]);
                    $persen = $margin[0]->persen;
                    $harga_jual = $detail['harga_beli'] + ($detail['harga_beli'] * $persen / 100);
                    $subtotal_nilai += ($harga_jual * $detail['jumlah']);
                }
            }

            // Update total penjualan
            $ppn = $subtotal_nilai * 0.10; // PPN 10%
            $total_nilai = $subtotal_nilai + $ppn;
            
            DB::update('UPDATE penjualan SET subtotal_nilai = ?, ppn = ?, total_nilai = ? WHERE idpenjualan = ?', [
                $subtotal_nilai, $ppn, $total_nilai, $idpenjualan
            ]);

            DB::commit();

            return redirect()->route('superadmin.penjualan.index')
                ->with('success', 'Penjualan berhasil ditambahkan.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id){
        $penjualan = DB::select('SELECT * FROM penjualan WHERE idpenjualan = ?', [$id]);
        $penjualan = $penjualan ? $penjualan[0] : null;

        if(!$penjualan){
            return redirect()->route('superadmin.penjualan.index')->with('error', 'Data penjualan tidak ditemukan.');
        }

        // Ambil detail penjualan
        $details = DB::select('
            SELECT 
                dp.*,
                b.nama as nama_barang,
                s.nama_satuan,
                b.harga as harga_beli
            FROM detail_penjualan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.penjualan_idpenjualan = ?
        ', [$id]);

        $margin = DB::select('SELECT * FROM margin_penjualan WHERE idmargin_penjualan = ?', [$penjualan->idmargin_penjualan]);
        $selectedMargin = $margin ? $margin[0] : null;

        return view('superadmin.penjualan.edit', compact('penjualan', 'details', 'selectedMargin'));
    }

    public function update(Request $request, $id){
        DB::beginTransaction();
        
        try {
            // Validasi
            $request->validate([
                'details' => 'required|array|min:1',
                'details.*.jumlah' => 'required|numeric|min:1'
            ]);

            // Hapus detail lama
            DB::delete('DELETE FROM detail_penjualan WHERE penjualan_idpenjualan = ?', [$id]);

            $penjualan = DB::select('SELECT idmargin_penjualan FROM penjualan WHERE idpenjualan = ?', [$id]);
            $idmargin = $penjualan[0]->idmargin_penjualan;

            // Insert detail baru dengan stored procedure
            $subtotal_nilai = 0;
            foreach ($request->details as $detail) {
                if ($detail['jumlah'] > 0) {
                    DB::statement('CALL tambahDetailpenjualan(?, ?, ?, ?)', [
                        $id,
                        $detail['idbarang'],
                        $detail['harga_beli'],
                        $detail['jumlah']
                    ]);
                    
                    $margin = DB::select('SELECT persen FROM margin_penjualan WHERE idmargin_penjualan = ?', [$idmargin]);
                    $persen = $margin[0]->persen;
                    $harga_jual = $detail['harga_beli'] + ($detail['harga_beli'] * $persen / 100);
                    $subtotal_nilai += ($harga_jual * $detail['jumlah']);
                }
            }

            // Update total
            $ppn = $subtotal_nilai * 0.11;
            $total_nilai = $subtotal_nilai + $ppn;
            
            DB::update('UPDATE penjualan SET subtotal_nilai = ?, ppn = ?, total_nilai = ? WHERE idpenjualan = ?', [
                $subtotal_nilai, $ppn, $total_nilai, $id
            ]);

            DB::commit();

            return redirect()->route('superadmin.penjualan.index')->with('success', 'Penjualan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id){
        DB::delete('DELETE FROM penjualan WHERE idpenjualan = ?', [$id]);
        return redirect()->route('superadmin.penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
    }
    
}

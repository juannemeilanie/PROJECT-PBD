<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ApenerimaanController extends Controller
{
    public function index(Request $request){
        $status = $request->query('status');
        
        if ($status === 'semua'){
            $penerimaan = DB::select('SELECT * FROM PENERIMAAN_VU');
        }elseif($status === 'nonaktif'){
            $penerimaan = DB::select('SELECT * FROM PENERIMAAN_VU
                                    WHERE status = 0');
        }else {
            $penerimaan = DB::select('SELECT * FROM PENERIMAAN1_VU');   
        }

        
        // DETAIL PENERIMAAN
        $detail = DB::select('
            SELECT dp.*, b.nama 
            FROM detail_penerimaan dp 
            JOIN barang b ON dp.barang_idbarang = b.idbarang
        ');

        // Group detail berdasarkan idpenerimaan
        $groupDetail = [];
        foreach ($detail as $d) {
            $groupDetail[$d->idpenerimaan][] = $d;
        }

        return view('adminn.penerimaan.penerimaan', ['penerimaan' => $penerimaan, 'status' => $status, 'groupDetail' => $groupDetail]);
    }  
    
    public function show($id){
        $penerimaan = DB::select('SELECT * FROM PENERIMAAN_VU WHERE "NOMOR PENERIMAAN" = ?', [$id]);
        $detail = DB::select('SELECT * FROM detail_penerimaan WHERE idpenerimaan = ?', [$id]);

        if(empty($penerimaan)){
            return redirect()->route('adminn.penerimaan.index')->with('error', 'Data penerimaan tidak ditemukan.');
        }

        return view('adminn.penerimaan.show', [
            'penerimaan' => $penerimaan[0],
            'detail' => $detail
        ]);
    }

    public function create(Request $request){
        // Ambil pengadaan yang sudah disetujui (status = 1)
        $pengadaan = DB::select('SELECT * FROM pengadaan WHERE status IN (1, 2)');
        
        $idpengadaan = $request->query('idpengadaan');
        $details = [];
        $selectedPengadaan = null;
        
        // Jika pengadaan dipilih, ambil detailnya
        if ($idpengadaan) {
            $selectedPengadaan = DB::select('SELECT * FROM pengadaan WHERE idpengadaan = ?', [$idpengadaan]);
            $selectedPengadaan = $selectedPengadaan ? $selectedPengadaan[0] : null;
            
            // Ambil detail barang dari pengadaan yang belum diterima lengkap
            $details = DB::select('
                SELECT 
                    dp.iddetail_pengadaan,
                    dp.idbarang,
                    b.nama as nama_barang,
                    s.nama_satuan,
                    dp.jumlah ,
                    dp.harga_satuan,
                    COALESCE(
                        (SELECT SUM(dpr.jumlah_terima) 
                         FROM detail_penerimaan dpr 
                         WHERE dpr.barang_idbarang = dp.idbarang 
                         AND dpr.idpenerimaan IN (
                             SELECT pr.idpenerimaan 
                             FROM penerimaan pr 
                             WHERE pr.idpengadaan = dp.idpengadaan
                         )
                        ), 0
                    ) as jumlah_diterima
                FROM detail_pengadaan dp
                JOIN barang b ON dp.idbarang = b.idbarang
                JOIN satuan s ON b.idsatuan = s.idsatuan
                WHERE dp.idpengadaan = ?
                HAVING (dp.jumlah - jumlah_diterima) > 0
            ', [$idpengadaan]);
        }

        return view('adminn.penerimaan.tambah', compact('pengadaan', 'details', 'selectedPengadaan', 'idpengadaan'));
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

            // Validasi input
            $request->validate([
                'idpengadaan' => 'required|exists:pengadaan,idpengadaan',
                'details' => 'required|array|min:1',
                'details.*.idbarang' => 'required|exists:barang,idbarang',
                'details.*.jumlah_terima' => 'required|numeric|min:0.01',
                'details.*.harga_terima' => 'required|numeric|min:0'
            ]);

            // Insert penerimaan
            DB::insert('INSERT INTO penerimaan (created_at, iduser, idpengadaan, status) 
                VALUES (?, ?, ?, ?)', [$now, $userId, $request->idpengadaan, 1]);

            $idpenerimaan = DB::getPdo()->lastInsertId();

            // Insert detail penerimaan (trigger akan otomatis update kartu_stok)
            foreach ($request->details as $detail) {
                if ($detail['jumlah_terima'] > 0) {
                    $subtotal = $detail['jumlah_terima'] * $detail['harga_terima'];

                    DB::insert('INSERT INTO detail_penerimaan (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima) 
                        VALUES (?, ?, ?, ?, ?)', [
                        $idpenerimaan,
                        $detail['idbarang'],
                        $detail['jumlah_terima'],
                        $detail['harga_terima'],
                        $subtotal
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('adminn.penerimaan.index')
                ->with('success', 'Penerimaan barang berhasil diproses. Stok dan kartu stok telah diperbarui otomatis.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id){
        $penerimaan = DB::select('SELECT * FROM penerimaan WHERE idpenerimaan = ?', [$id]);
        $penerimaan = $penerimaan ? $penerimaan[0] : null;

        if(!$penerimaan){
            return redirect()->route('adminn.penerimaan.index')->with('error', 'Data penerimaan tidak ditemukan.');
        }

           $details = DB::select('
            SELECT 
                dp.*,
                b.nama as nama_barang,
                s.nama_satuan
            FROM detail_penerimaan dp
            JOIN barang b ON dp.barang_idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.idpenerimaan = ?
        ', [$id]);

        $pengadaan = DB::select('SELECT * FROM pengadaan WHERE idpengadaan = ?', [$penerimaan->idpengadaan]);
        $selectedPengadaan = $pengadaan ? $pengadaan[0] : null;

        return view('adminn.penerimaan.edit', compact('penerimaan', 'details', 'selectedPengadaan'));
    }

   
    public function update(Request $request, $id){
        DB::beginTransaction();
        
        try {
            // Validasi
            $request->validate([
                'details' => 'required|array|min:1',
                'details.*.jumlah_terima' => 'required|numeric|min:0.01',
                'details.*.harga_terima' => 'required|numeric|min:0'
            ]);

            // Hapus detail lama (kartu stok perlu dihapus manual atau disesuaikan)
            DB::delete('DELETE FROM detail_penerimaan WHERE idpenerimaan = ?', [$id]);

            // Insert detail baru
            foreach ($request->details as $detail) {
                if ($detail['jumlah_terima'] > 0) {
                    DB::insert('INSERT INTO detail_penerimaan (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan) 
                        VALUES (?, ?, ?, ?)', [
                        $id,
                        $detail['idbarang'],
                        $detail['jumlah_terima'],
                        $detail['harga_terima']
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('adminn.penerimaan.index')->with('success', 'Penerimaan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id){
        DB::delete('DELETE FROM penerimaan WHERE idpenerimaan = ?', [$id]);
        return redirect()->route('adminn.penerimaan.index')->with('success', 'Penerimaan berhasil dihapus.');
    }
}

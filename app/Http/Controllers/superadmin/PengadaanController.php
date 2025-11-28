<?php

namespace App\Http\Controllers\superadmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PengadaanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        if ($status == 'sebagian'){
            $pengadaan = DB::select('SELECT * FROM PENGADAAN_VU 
                                    WHERE status =2 ORDER BY TANGGAL DESC');
        }elseif($status == 'nonaktif'){
            $pengadaan = DB::select('SELECT * FROM PENGADAAN_VU
                                    WHERE status = 0 ORDER BY TANGGAL DESC');
        }else {
            $pengadaan = DB::select('SELECT * FROM PENGADAAN1_VU ORDER BY TANGGAL DESC');   
        }

        $detail_pengadaan = DB::select('SELECT dp.*, b.nama FROM detail_pengadaan dp JOIN barang b ON dp.idbarang = b.idbarang');

        // Kelompokkan detail berdasarkan idpengadaan
        $groupDetail = [];
        foreach ($detail_pengadaan as $d) {
            $groupDetail[$d->idpengadaan][] = $d; // gunakan idpengadaan (bukan nomor_pengadaan)
        }

        // Hitung sisa barang untuk setiap pengadaan
        $sisaBarang = DB::select('
            SELECT 
                dp.idpengadaan,
                b.nama,
                dp.jumlah AS jumlah_pesan,
                COALESCE(SUM(dpen.jumlah_terima), 0) AS jumlah_terima,
                (dp.jumlah - COALESCE(SUM(dpen.jumlah_terima), 0)) AS sisa
            FROM detail_pengadaan dp
            JOIN barang b ON dp.idbarang=b.idbarang

            JOIN penerimaan p ON p.idpengadaan = dp.idpengadaan
            JOIN detail_penerimaan dpen ON dpen.idpenerimaan = p.idpenerimaan 
                AND dp.idbarang = dpen.barang_idbarang
            GROUP BY dp.idpengadaan, dp.idbarang, b.nama, dp.jumlah;
        ');

        $groupSisa = [];
        foreach ($sisaBarang as $s) {
            $groupSisa[$s->idpengadaan][] = $s;
        }


        return view('superadmin.pengadaan.pengadaan', compact('pengadaan', 'status', 'groupDetail', 'groupSisa'));
    }

    public function show($id)
    {
        $pengadaan = DB::select('SELECT * FROM PENGADAAN_VU WHERE "NOMOR PENGADAAN" = ?', [$id]);
        $detail = DB::select('SELECT dp.* , b.nama AS barang FROM detail_pengadaan dp JOIN barang b ON dp.idbarang=b.idbarang WHERE dp.idpengadaan = ?', [$id]);

        if (empty($pengadaan)) {
            return redirect()->route('superadmin.pengadaan.index')->with('error', 'Data pengadaan tidak ditemukan.');
        }

        return view('superadmin.pengadaan.show', [
            'pengadaan' => $pengadaan[0],
            'detail' => $detail
        ]);
    }

    public function create()
    {
        $vendor = DB::select('SELECT * FROM vendor');
        $users = DB::select('SELECT * FROM user');
        $barang = DB::select('SELECT * FROM barang');
        return view('superadmin.pengadaan.tambah', compact('vendor', 'users', 'barang'));
    }

    public function store(Request $request)
    {
        $now = now();

        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->withErrors(['login' => 'Session user tidak ditemukan, silakan login ulang.']);
        }
        $userId = $user->iduser;

        $request->validate([
            'vendor_idvendor' => 'required',
            'subtotal_nilai' => 'required|numeric',
            'ppn' => 'required|numeric',
            'total_nilai' => 'required|numeric',
            'barang_id' => 'required|array',
            'harga' => 'required|array',
            'jumlah' => 'required|array',
        ]);

        // Simpan pengadaan
        DB::insert(
            'INSERT INTO pengadaan (created_at, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$now, $userId, 1, $request->vendor_idvendor, $request->subtotal_nilai, $request->ppn, $request->total_nilai]
        );

        $pengadaanId = DB::getPdo()->lastInsertId();

        $barangIds = $request->barang_id ?? [];
        $jumlahs = $request->jumlah ?? [];
        $hargas = $request->harga ?? [];

        // Cegah error kalau array kosong
        if (count($barangIds) > 0) {
            for ($i = 0; $i < count($barangIds); $i++) {
                if (!$barangIds[$i]) continue; // skip kalau kosong
                $subtotal = ($jumlahs[$i] ?? 0) * ($hargas[$i] ?? 0);

                DB::insert(
                    'INSERT INTO detail_pengadaan (idpengadaan, idbarang, jumlah, harga_satuan, sub_total)
                     VALUES (?, ?, ?, ?, ?)',
                    [$pengadaanId, $barangIds[$i], $jumlahs[$i], $hargas[$i], $subtotal]
                );
            }
        }

        return redirect()->route('superadmin.pengadaan.index')->with('success', 'Pengadaan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pengadaan = DB::select('SELECT * FROM pengadaan WHERE idpengadaan = ?', [$id]);
        $pengadaan = $pengadaan ? $pengadaan[0] : null;

        $vendor = DB::select('SELECT * FROM VN1_VU');
        $users = DB::select('SELECT * FROM user');

        if (!$pengadaan) {
            return redirect()->route('superadmin.pengadaan.index')->with('error', 'Data pengadaan tidak ditemukan.');
        }

        return view('superadmin.pengadaan.edit', compact('pengadaan', 'vendor', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_iduser' => 'required',
            'status' => 'required',
            'vendor_idvendor' => 'required',
            'subtotal_nilai' => 'required',
            'ppn' => 'required',
            'total_nilai' => 'required',
        ]);

        DB::update(
            'UPDATE pengadaan
             SET user_iduser = ?, status = ?, vendor_idvendor = ?, subtotal_nilai = ?, ppn = ?, total_nilai = ?
             WHERE idpengadaan = ?',
            [
                $request->input('user_iduser'),
                $request->input('status'),
                $request->input('vendor_idvendor'),
                $request->input('subtotal_nilai'),
                $request->input('ppn'),
                $request->input('total_nilai'),
                $id
            ]
        );

        return redirect()->route('superadmin.pengadaan.index')->with('success', 'Pengadaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::delete('DELETE FROM detail_pengadaan WHERE idpengadaan = ?', [$id]);
        DB::delete('DELETE FROM pengadaan WHERE idpengadaan = ?', [$id]);
        return redirect()->route('superadmin.pengadaan.index')->with('success', 'Pengadaan berhasil dihapus.');
    }
}

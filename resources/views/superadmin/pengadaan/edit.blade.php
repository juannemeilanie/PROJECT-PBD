<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengadaan</title>
    <style>
        /* Gunakan style yang sama seperti halaman tambah */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: #f4f6fa;
            color: #333;
            justify-content: center;
        }

        .form-box {
            background-color: #ffffff;
            width: 100%;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            max-width: 500px;
        }

        h2 {
            color: #0b3d91;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: #0b3d91;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #f9f9f9;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #0b3d91;
            background-color: white;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
            display: inline-block;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-primary {
            background-color: #0b3d91;
            color: white;
        }

        .btn-primary:hover {
            background-color: #1454b8;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(11, 61, 145, 0.3);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Edit Data Pengadaan</h2>

        <form action="{{ route('superadmin.pengadaan.update', $pengadaan->idpengadaan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="user_iduser">Nama User</label>
                <select name="user_iduser" id="user_iduser" required>
                    <option value="">-- Pilih User --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->iduser }}" {{ $pengadaan->user_iduser == $user->iduser ? 'selected' : '' }}>
                            {{ $user->username }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="created_at">Tanggal Pengadaan</label>
                <input type="date" name="created_at" id="created_at"
                       value="{{ date('Y-m-d', strtotime($pengadaan->created_at)) }}" required>
            </div>

            <div class="form-group">
                <label for="vendor_idvendor">Nama Vendor</label>
                <select name="vendor_idvendor" id="vendor_idvendor" required>
                    <option value="">-- Pilih Vendor Aktif --</option>
                    @foreach ($vendor as $v)
                        <option value="{{ $v->{'NOMOR VENDOR'} }}" {{ $pengadaan->vendor_idvendor == $v->{'NOMOR VENDOR'} ? 'selected' : '' }}>
                            {{ $v->{'NAMA VENDOR'} }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="1" {{ $pengadaan->status == 1 ? 'selected' : '' }}>Selesai</option>
                    <option value="0" {{ $pengadaan->status == 0 ? 'selected' : '' }}>Batal</option>
                </select>
            </div>

            <div class="form-group">
                <label for="subtotal_nilai">Subtotal Nilai</label>
                <input type="text" name="subtotal_nilai" id="subtotal_nilai"
                       value="{{ $pengadaan->subtotal_nilai }}" placeholder="Masukkan subtotal" required>
            </div>

            <div class="form-group">
                <label for="ppn">PPN (%)</label>
                <input type="text" name="ppn" id="ppn" value="{{ $pengadaan->ppn }}" placeholder="Masukkan nilai PPN" required>
            </div>

            <div class="form-group">
                <label for="total_nilai">Total Nilai</label>
                <input type="text" name="total_nilai" id="total_nilai"
                       value="{{ $pengadaan->total_nilai }}" placeholder="Masukkan total nilai" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('superadmin.pengadaan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>

@extends('layouts.lte.main')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <style>

        .main {
            flex: 1;
            padding: 30px 50px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 26px;
            font-weight: bold;
            color: #0b3d91;
        }

        .form-box {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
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
            gap: 15px;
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

        .error {
            color: #d9534f;
            font-size: 13px;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main {
                padding: 20px;
            }

            .form-box {
                padding: 25px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
        <main class="main">
        <div class="topbar">
            <h2>Tambah Barang</h2>
        </div><!DOCTYPE html>
<body>
    <form action="{{ route('adminn.barang.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="jenis">Jenis Barang</label>
            <input type="text" name="jenis" id="jenis" required>
        </div>

        <div class="form-group">
            <label for="nama">Nama Barang</label>
            <input type="text" name="nama" id="nama" required>
        </div>

        <div class="form-group">
        <label for="idsatuan">Satuan</label>
            <select name="idsatuan" id="idsatuan" required>
                <option value="">-- Pilih Satuan --</option>
                @foreach($satuan as $s)
                    <option value="{{ $s->idsatuan }}">{{ $s->nama_satuan }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="harga">Harga</label>
            <input type="number" name="harga" id="harga" required>
        </div>

        <div class="form-actions">
            
            <a href="{{ route('adminn.barang.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</body>
@endsection
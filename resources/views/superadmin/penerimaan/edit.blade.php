@extends('layouts.lte.main')
@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penerimaan</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6fa;
        }
        h2, h1 {
            color: #0b3d91;
            margin-bottom: 20px;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: 50px auto;
            margin-top: 10px;
        }
        label {
            font-weight: 600;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 6px;
            margin-bottom: 15px;
        }
        .barang-box {
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e5e5;
            margin-bottom: 20px;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }
        button, .back {
            background-color: #0b3d91;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        button:hover, .back:hover {
            background-color: #1454b8;
        }
    </style>
</head>

<body>

<h2>Edit Penerimaan Barang</h2>

<div class="card">

    @if(session('error'))
    <div style="background:#fdecea;border:1px solid #f5c2c2;color:#b71c1c;padding:10px;border-radius:6px;margin-bottom:15px;">
        {{ session('error') }}
    </div>
    @endif

    <form method="POST" action="{{ route('superadmin.penerimaan.update', $penerimaan->idpenerimaan) }}">
        @csrf
        @method('PUT')

        <div style="background:#f1f1f1;padding:15px;border-radius:6px;margin-bottom:20px;">
            <p><strong>No. PO:</strong> PO-{{ str_pad($selectedPengadaan->idpengadaan, 4, '0', STR_PAD_LEFT) }}</p>
            <p><strong>Tanggal:</strong> {{ $selectedPengadaan->created_at }}</p>
        </div>

        <h3 style="color:#0b3d91;margin-bottom:20px;">Detail Barang yang Diterima</h3>

        @foreach($details as $index => $detail)
        <div class="barang-box">

            <label>Barang</label>
            <input type="text" readonly value="{{ $detail->nama_barang }} ({{ $detail->nama_satuan }})">
            <input type="hidden" name="details[{{ $index }}][idbarang]" value="{{ $detail->barang_idbarang }}">

            <label>Jumlah Terima</label>
            <input type="number" 
                   name="details[{{ $index }}][jumlah_terima]"
                   value="{{ $detail->jumlah_terima }}"
                   min="0.01" step="0.01" required>

            <label>Harga Terima</label>
            <input type="number" 
                   name="details[{{ $index }}][harga_terima]"
                   value="{{ $detail->harga_satuan_terima }}"
                   min="0" step="0.01" required>

        </div>
        @endforeach

        <div class="actions">
            <a href="{{ route('superadmin.penerimaan.index') }}" class="back">Kembali</a>
            <button type="submit">Update Penerimaan</button>
        </div>

    </form>
</div>

</body>
</html>

@endsection

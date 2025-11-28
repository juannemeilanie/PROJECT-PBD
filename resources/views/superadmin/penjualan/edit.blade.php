@extends('layouts.lte.main')
@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penjualan</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6fa;
        }
        h1, h2 {
            color: #0b3d91;
            margin-bottom: 20px;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        label {
            font-weight: 600;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 6px;
            margin-bottom: 15px;
        }
        .barang-box {
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        button, .back-btn {
            background-color: #0b3d91;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        button:hover, .back-btn:hover {
            background-color: #1454b8;
        }        
        .summary {
            text-align: right;
            margin-top: 20px;
            font-weight: 600;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Penjualan</h1>

    @if(session('error'))
    <div style="background:#fdecea;border:1px solid #f5c2c2;color:#b71c1c;padding:12px;border-radius:6px;margin-bottom:15px;">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fdecea;border:1px solid #f5c2c2;color:#b71c1c;padding:12px;border-radius:6px;margin-bottom:15px;">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('superadmin.penjualan.update', $penjualan->idpenjualan) }}" id="penjualanForm">
        @csrf
        @method('PUT')

        <div class="card">
            <h4>Informasi Penjualan</h4>

            <div style="background:#f1f1f1;padding:15px;border-radius:6px;margin-bottom:20px;">
                <p><strong>Margin:</strong> {{ $selectedMargin->persen }}%</p>
                <p><strong>Tanggal:</strong> {{ $penjualan->created_at }}</p>
            </div>

            <h4>Detail Barang</h4>

            @foreach($details as $index => $detail)
            <div class="barang-box">

                <label>Barang</label>
                <input type="text" readonly
                       value="{{ $detail->nama_barang }} ({{ $detail->nama_satuan }})">
                <input type="hidden" name="details[{{ $index }}][idbarang]" value="{{ $detail->idbarang }}">
                <input type="hidden" name="details[{{ $index }}][harga_beli]" value="{{ $detail->harga_beli }}">

                <label>Harga Beli</label>
                <input type="number" readonly value="{{ $detail->harga_beli }}">

                <label>Jumlah</label>
                <input type="number"
                       name="details[{{ $index }}][jumlah]"
                       value="{{ $detail->jumlah }}"
                       min="1" step="1" required
                       onchange="calculateTotal()">

                <label>Harga Jual</label>
                <input type="number" readonly value="{{ $detail->harga_satuan }}">

            </div>
            @endforeach

            <div class="summary">
                <div >
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($penjualan->subtotal_nilai, 0, ',', '.') }}</span>
                </div>
                <div >
                    <span>PPN (10%):</span>
                    <span>Rp {{ number_format($penjualan->ppn, 0, ',', '.') }}</span>
                </div>
                <div >
                    <span>Total:</span>
                    <span>Rp {{ number_format($penjualan->total_nilai, 0, ',', '.') }}</span>
                </div>
            </div>
    
            <div class="actions">
                <a href="{{ route('superadmin.penjualan.index') }}" class="back-btn">Kembali</a>
                <button type="submit">Update Penjualan</button>
            </div>
        </div>

    </form>

</div>

</body>
</html>

@endsection

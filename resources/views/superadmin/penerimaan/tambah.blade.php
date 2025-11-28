@extends('layouts.lte.main')
@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penerimaan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6fa;
        }
        h2 {
            color: #0b3d91;
            margin-bottom: 20px;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: 50px;
            margin-top: 10px;
        }
        label {
            font-weight: 600;
            color: #333;
        }
        select, input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 6px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #eee;
            text-align: center;
            padding: 10px;
        }
        th {
            background-color: #0b3d91;
            color: white;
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
        .summary {
            text-align: right;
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
    <h2>Penerimaan Barang</h2>


        <!-- Error -->
        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Card Utama -->
        <div class="card">

            <!-- Form Pilih Pengadaan -->
            <form method="GET" action="{{ route('superadmin.penerimaan.create') }}" id="selectPengadaanForm">
                <label >Pilih Pengadaan</label>
                <select name="idpengadaan" id="pengadaanSelect"
                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                    onchange="this.form.submit()" required>
                    <option value="">-- Pilih Pengadaan --</option>
                    @foreach($pengadaan as $p)
                    <option value="{{ $p->idpengadaan }}" 
                        {{ $idpengadaan == $p->idpengadaan ? 'selected' : '' }}>
                        {{ ($p->idpengadaan) }} - {{ $p->created_at }}
                    </option>
                    @endforeach
                </select>
            </form>

            <!-- Detail Barang -->
            @if(!empty($details) && count($details) > 0)

            <form method="POST" action="{{ route('superadmin.penerimaan.store') }}">
                @csrf

                <div class="card-box">
                    <input type="hidden" name="idpengadaan" value="{{ $idpengadaan }}">

                    <h5>Detail Barang yang Diterima</h5>

                    @foreach($details as $index => $detail)
                    <div >
                        <label class="block font-semibold">Barang</label>
                        <input type="text" readonly
                            class="w-full px-4 py-2 bg-gray-100 border rounded-lg"
                            value="{{ $detail->nama_barang }} ({{ $detail->nama_satuan }})">
                        <input type="hidden" name="details[{{ $index }}][idbarang]" value="{{ $detail->idbarang }}">

                        <div>
                            <label class="font-semibold">Jumlah PO</label>
                            <input type="number" readonly
                                class="w-full px-4 py-2 bg-gray-100 border rounded-lg"
                                value="{{ $detail->jumlah }}">
                        </div>

                        <div>
                            <label class="font-semibold">Jumlah Terima</label>
                            <input type="number" name="details[{{ $index }}][jumlah_terima]"
                                min="0.01"
                                max="{{ $detail->jumlah - $detail->jumlah_diterima }}"
                                step="0.01"
                                required
                                class="w-full px-4 py-2 border rounded-lg"
                                value="{{ $detail->jumlah - $detail->jumlah_diterima }}"
                                oninvalid="
                                if (this.value <= 0) {
                                    this.setCustomValidity('Jumlah terima harus lebih dari 0');
                                } else if (this.value > this.max) {
                                    this.setCustomValidity('Jumlah terima tidak boleh melebihi (Maksimal: {{ $detail->jumlah - $detail->jumlah_diterima }})');
                                } else {
                                    this.setCustomValidity('Input tidak valid');
                                }"
                                oninput="this.setCustomValidity('')">
                        </div>
                    </div>

                    <div class="summary">
                        Harga satuan: <strong>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <input type="hidden" name="details[{{ $index }}][harga_terima]" value="{{ $detail->harga_satuan }}">
                    </div>
                    @endforeach

                    <div class="actions">
                        <a href="{{ route('superadmin.penerimaan.index') }}" class="back">Kembali</a>
                        <button type="submit" class="btn-proses">Simpan Penerimaan</button>
                    </div>
                </div>
            </form>

            @elseif($idpengadaan)
            <div class="card-box bg-yellow-50 border border-yellow-300 text-yellow-800">
                Semua barang sudah diterima lengkap.
            </div>
            @endif
        </div>

    @endsection

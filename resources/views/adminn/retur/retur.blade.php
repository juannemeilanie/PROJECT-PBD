@extends('layouts.lte.main')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Retur</title>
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

        .table {
            width: 100%;
            border-collapse: collapse; 
            border-radius: 8px; 
            overflow: hidden;
        }
        .table-box {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 50px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.08); 
            transition: all 0.3s ease;
        }  
        td {
            border: 1px solid #eee;
            padding: 16px 20px;
            text-align: center;
            border-bottom: none;
        }    
        th{
            background: #0b3d91;
            color: white;
            font-weight: 600;
            padding: 16px 20px;
            text-align: center;
            border: none;
        }
        tbody tr:nth-child(even) {
            background-color: #f8f8f8; /* Warna abu-abu yang sangat muda untuk baris genap */
        }
        tbody tr:hover{
            background-color: #f0f0f0;
        }

    </style>
</head>
<body>

    <main class="main">
        <div class="topbar">
            <h2>Retur</h2>
        </div>

        <div class="table-box">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Retur</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>ID Penerimaan</th>
                        <th>Jumlah</th>
                        <th>Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($retur as $r)
                    <tr>
                        <td>{{ $r->{'NOMOR RETUR'} }}</td>
                        <td>{{ $r->{'NAMA USER'} }}</td>  
                        <td>{{ $r->{'Tanggal'} }}</td>
                        <td>{{ $r->{'NOMOR PENERIMAAN'} }}</td>
                        <td>{{ $r->{'Jumlah'} }}</td>
                        <td>{{ $r->{'Alasan'} }}</td>
                    </tr> 
                    @endforeach
                    <tr><td colspan="6" style="text-align:center;">Belum ada data Retur</td></tr>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
@endsection
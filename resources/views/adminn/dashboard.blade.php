@extends('layouts.lte.main')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Super Admin</title>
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


        /* ========== CARDS ========== */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 12px rgba(0,0,0,0.15);
        }

        .card h3 {
            font-size: 14px;
            color: #777;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #0b3d91;
            margin-top: 8px;
        }

        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .feature-box {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 25px;
            border-top: 4px solid #0b3d91;
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .feature-box:hover {
            transform: translateY(-4px);
            border-color: #1454b8;
        }

        .feature-box a {
            font-size: 18px;
            color: #0b3d91;
            margin-bottom: 8px;
        }
        .feature-box p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }
      
        @media (max-width: 768px) {

            .main {
                padding: 20px;
            }
        }

    </style>
</head>
<body>

    
    <main class="main">
        <div class="topbar">
            <h2>Dashboard Admin</h2>
        </div>

     
        <div class="cards">
            <div class="card">
                <h3>Total Barang</h3>
                <p>7</p>
            </div>
            <div class="card">
                <h3>Transaksi Bulan Ini</h3>
                <p>0</p>
            </div>
        </div>

       
        <h3 style="font-size:18px; margin-bottom:15px; color:#333;">Fitur Utama</h3>
        <div class="features">
            <div class="feature-box">
                <a href="{{ route('adminn.penjualan.index') }}">Penjualan</a>
                <p>Total Penjualan</p>
            </div>
            <div class="feature-box">
                <a href="{{ route('adminn.pengadaan.index') }}">Pengadaan</a>
                <p>Pengadaan bulan ini</p>
            </div>
            <div class="feature-box">
                <a href="{{ route('adminn.penerimaan.index') }}">Penerimaan</a>
                <p>Penerimaan Barang</p>
            </div>
            <div class="feature-box">
                <a href="{{ route('adminn.retur.index') }}">Retur</a>
                <p>Total Retur</p>
            </div>
         </div>
    </main>
</body>
</html>
@endsection
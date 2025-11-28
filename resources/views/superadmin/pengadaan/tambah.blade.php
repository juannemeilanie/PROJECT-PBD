@extends('layouts.lte.main')
@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengadaan</title>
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
            margin: auto;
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
    <h2>Tambah Pengadaan</h2>

    
    @if(session('success'))
        <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:10px;border-radius:6px;margin-bottom:10px;">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
    <div style="background:#fdecea;border:1px solid #f5c2c2;color:#b71c1c;padding:10px;border-radius:6px;margin-bottom:10px;">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fdecea;border:1px solid #f5c2c2;color:#b71c1c;padding:10px;border-radius:6px;margin-bottom:10px;">
        <ul style="margin:0;padding-left:18px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card">
        <form action="{{ route('superadmin.pengadaan.store') }}" method="POST">
            @csrf
            <div>
                <label for="vendor">Vendor</label>
                <select name="vendor_idvendor" id="vendor" required oninvalid="this.setCustomValidity('Vendor wajib dipilih')" oninput="this.setCustomValidity('')">
                    <option value="">-- pilih vendor --</option>
                    @foreach($vendor as $v)
                        <option value="{{ $v->idvendor }}">{{ $v->nama_vendor }}</option>
                    @endforeach
                </select>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="detail-body">
                    <tr>
                        <td>
                            <select class="barang" name="barang_id[]" oninvalid="this.setCustomValidity('Barang wajib dipilih')" oninput="this.setCustomValidity('')">
                                <option value="">-- pilih barang --</option>
                                @foreach($barang as $b)
                                    <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">{{ $b->nama }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" class="harga" name="harga[]" readonly></td>
                        <td><input type="number" class="jumlah" name="jumlah[]" min="1" value="1" oninvalid="this.setCustomValidity('Jumlah tidak boleh kurang dari 1')" oninput="this.setCustomValidity('')"></td>
                        <td><input type="number" class="subtotal" name="subtotal[]" readonly></td>
                        <td>
                            <button type="button" class="tambah">+</button>
                            <button type="button" class="hapus">-</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="summary">
                <p>Subtotal: <span id="subtotal-text">0</span></p>
                <p>PPN (10%): <span id="ppn-text">0</span></p>
                <p>Total: <span id="total-text">0</span></p>
            </div>

            <input type="hidden" name="subtotal_nilai" id="subtotal_nilai">
            <input type="hidden" name="ppn" id="ppn">
            <input type="hidden" name="total_nilai" id="total_nilai">

            <div class="actions">
                <a href="{{ route('superadmin.pengadaan.index') }}" class="back">Kembali</a>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </div>

    <script>
        const body = document.getElementById('detail-body');

        body.addEventListener('change', e => {
            if (e.target.classList.contains('barang')) {
                const harga = e.target.selectedOptions[0].getAttribute('data-harga') || 0;
                const row = e.target.closest('tr');
                row.querySelector('.harga').value = harga;
                hitungSubtotal(row);
                updateTotal();
            }

            if (e.target.classList.contains('jumlah')) {
                const row = e.target.closest('tr');
                hitungSubtotal(row);
                updateTotal();
            }
        });

        body.addEventListener('click', e => {
            if (e.target.classList.contains('tambah')) {
                const newRow = e.target.closest('tr').cloneNode(true);
                newRow.querySelectorAll('input').forEach(i => i.value = '');
                newRow.querySelector('.barang').selectedIndex = 0;
                body.appendChild(newRow);
            }

            if (e.target.classList.contains('hapus')) {
                const row = e.target.closest('tr');
                if (body.rows.length > 1) {
                    row.remove();
                    updateTotal();
                }
            }
        });

        function hitungSubtotal(row) {
            const harga = parseFloat(row.querySelector('.harga').value) || 0;
            const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
            const subtotal = harga * jumlah;
            row.querySelector('.subtotal').value = subtotal;
        }

        function updateTotal() {
            let subtotal = 0;
            document.querySelectorAll('.subtotal').forEach(s => {
                subtotal += parseFloat(s.value) || 0;
            });
            const ppn = subtotal * 0.1;
            const total = subtotal + ppn;

            document.getElementById('subtotal-text').innerText = subtotal.toFixed(2);
            document.getElementById('ppn-text').innerText = ppn.toFixed(2);
            document.getElementById('total-text').innerText = total.toFixed(2);

            document.getElementById('subtotal_nilai').value = subtotal;
            document.getElementById('ppn').value = ppn;
            document.getElementById('total_nilai').value = total;
        }
    </script>
</body>
</html>
@endsection
@extends('layouts.lte.main')

@section('content')
    <style>
        .detail-row {
            display: none;
        }
        .detail-row.show {
            display: table-row;
        }
        .btn-detail {
            padding: 5px 10px;
            background-color: #17a2b8;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-detail:hover {
            background-color: #138496;
        }
    </style>
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Penjualan</h3>
                </div>
            </div>
            <br>
    
        <div class="table-box">
            <a href="{{ route('adminn.penjualan.create') }}" class="btn btn-primary">+ Tambah Penjualan</a>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Penjualan</th>
                        <th>Tanggal</th>
                        <th>Subtotal</th>
                        <th>PPN</th>
                        <th>Total</th>
                        <th>Nama</th>
                        <th>Margin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penjualan as $p)
                    <tr>
                        <td>{{ $p->idpenjualan }}</td> 
                        <td>{{ $p->created_at}}</td>
                        <td>{{ $p->subtotal_nilai }}</td>
                        <td>{{ $p->ppn}}</td>
                        <td>{{ $p->total_nilai }}</td>
                        <td>{{ $p->iduser}}</td>
                        <td>{{ $p->idmargin_penjualan}} </td>
                        <td>
                            <button class="btn-detail" onclick="toggleDetail({{ $p->idpenjualan }})">Detail</button>                            
                            <a href="{{ route('adminn.penjualan.edit', $p->idpenjualan) }}"  class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('adminn.penjualan.destroy', $p->idpenjualan) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengadaan ini?')">Hapus</button>
                            </form>
                        </td>
                        @endforeach
                    </tr>
                    
                    <tr id="detail{{ $p->idpenjualan }}" class="detail-row">
                        <td colspan="8">
                            <table class="table table-sm mb-0">
                                <thead class="table-secondary">
                                    <tr>
                                        <th>No</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $details = $groupDetail[$p->idpenjualan] ?? []; @endphp
                                    @foreach ($details as $index => $d)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $d->nama }}</td>
                                        <td>{{ $d->jumlah }}</td>
                                        <td>{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                        <td>{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach

                                    @if(empty($details))
                                    <tr><td colspan="5" class="text-center text-muted">Tidak ada detail</td></tr>
                                    @endif
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div> 
    <script>
    function toggleDetail(id) {
        const row = document.getElementById('detail' + id);
        row.classList.toggle('show');
    }
</script> 
</body>
</html>
@endsection
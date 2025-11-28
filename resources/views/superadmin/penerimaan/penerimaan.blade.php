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
                    <h3 class="mb-0">Penerimaan</h3>
                </div>
            </div>
             @if(session('success'))
                <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:10px;border-radius:6px;margin-bottom:10px;">
                    {{ session('success') }}
                </div>
            @endif

                <!-- Error -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <br>
            
            <form method="GET" action="{{ route('superadmin.penerimaan.index') }}">
                <h5>Status</h5>
                <select name="status" onchange="this.form.submit()">
                    <option value="">Selesai</option>
                    
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Gagal</option>
                    <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua</option>
                </select>
            </form>
            <br>
        <div class="table-box">
            <a href="{{ route('superadmin.penerimaan.create') }}" class="btn btn-primary">+ Tambah Penerimaan</a>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Penerimaan</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>ID Pengadaan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penerimaan as $p)
                    <tr>
                        <td>{{ $p->{'NOMOR PENERIMAAN'} }}</td>
                        <td>{{ $p->{'NAMA USER'} }}</td>  
                        <td>{{ $p->{'TANGGAL'} }}</td>
                        <td>{{ $p->{'NOMOR PENGADAAN'} }}</td>
                        <td>{{ $p->{'STATUS'} == 1 ? 'Selesai' : 'Gagal' }}</td>
                        <td>
                                                        <button class="btn-detail" onclick="toggleDetail({{ $p->{'NOMOR PENERIMAAN'} }})">Detail</button> 
                            <a href="{{ route('superadmin.penerimaan.edit', $p->{'NOMOR PENERIMAAN'}) }}"  class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('superadmin.penerimaan.destroy', $p->{'NOMOR PENERIMAAN'}) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengadaan ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr> 
                                        
                    <tr id="detail{{ $p->{'NOMOR PENERIMAAN'} }}" class="detail-row">
                        <td colspan="8">
                            <table class="table table-sm mb-0">
                                <thead class="table-secondary">
                                    <tr>
                                        <th>No</th>
                                        <th>Barang</th>
                                        <th>Jumlah Terima</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $details = $groupDetail[$p->{'NOMOR PENERIMAAN'}] ?? []; @endphp
                                    @foreach ($details as $index => $d)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $d->nama }}</td>
                                        <td>{{ $d->jumlah_terima }}</td>
                                        <td>{{ number_format($d->harga_satuan_terima, 0, ',', '.') }}</td>
                                        <td>{{ number_format($d->sub_total_terima, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach

                                    @if (empty($details))
                                    <tr><td colspan="5" class="text-center text-muted">Tidak ada detail</td></tr>
                                    @endif
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
        <script>
function toggleDetail(id) {
    const row = document.getElementById('detail' + id);
    row.classList.toggle('show');
}
</script>
</body>
</html>
@endsection
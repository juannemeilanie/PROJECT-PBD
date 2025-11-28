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
            <br>
            
            <form method="GET" action="{{ route('adminn.penerimaan.index') }}">
                <h5>Status</h5>
                <select name="status" onchange="this.form.submit()">
                    <option value="">Aktif</option>
                    
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua</option>
                </select>
            </form>
            <br>
        <div class="table-box">
            <a href="{{ route('adminn.penerimaan.create') }}" class="btn btn-primary">+ Tambah Penerimaan</a>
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
                        <td>{{ $p->{'STATUS'} == 1 ? 'Aktif' : 'Nonaktif' }}</td>
                        <td>
                                                        <button class="btn-detail" onclick="toggleDetail({{ $p->{'NOMOR PENERIMAAN'} }})">Detail</button> 
                            <a href="{{ route('adminn.penerimaan.edit', $p->{'NOMOR PENERIMAAN'}) }}"  class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('adminn.penerimaan.destroy', $p->{'NOMOR PENERIMAAN'}) }}" method="POST" style="display:inline;">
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
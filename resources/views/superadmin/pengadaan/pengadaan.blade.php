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
                    <h3 class="mb-0">Pengadaan</h3>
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
            <form method="GET" action="{{ route('superadmin.pengadaan.index') }}">
                <h5>Status</h5>
                <select name="status" onchange="this.form.submit()">
                    <option value="">Diproses</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Selesai</option>
                    <option value="sebagian" {{ request('status') == 'sebagian' ? 'selected' : '' }}>Sebagian</option>
                </select>
            </form>
        </div>
        <br>

        <div class="table-box">
            <a href="{{ route('superadmin.pengadaan.create') }}" class="btn btn-primary">+ Tambah Pengadaan</a>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Pengadaan</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Subtotal</th>
                        <th>PPN</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengadaan as $p)
                    <tr>
                        <td>{{ $p->{'NOMOR PENGADAAN'} }}</td>
                        <td>{{ $p->{'NAMA USER'} }}</td>  
                        <td>{{ $p->{'TANGGAL'} }}</td>
                        <td>
                            @if ($p->{'STATUS'} == 1)
                                Diproses
                            @elseif ($p->{'STATUS'} == 2)
                                Sebagian
                            @else
                                Selesai
                            @endif
                        </td>
                        <td>{{ $p->{'SUBTOTAL'} }}</td>
                        <td>{{ $p->{'PPN'} }}</td>
                        <td>{{ $p->{'TOTAL'} }}</td>
                        <td>
                            <button class="btn-detail" onclick="toggleDetail({{ $p->{'NOMOR PENGADAAN'} }})">Detail</button>                            <a href="{{ route('superadmin.pengadaan.edit', $p->{'NOMOR PENGADAAN'}) }}"  class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('superadmin.pengadaan.destroy', $p->{'NOMOR PENGADAAN'}) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengadaan ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr> 

                    <tr class="detail-row" id="detail{{ $p->{'NOMOR PENGADAAN'} }}">
                    <td colspan="8">
                    <table class="table mb-0 table-sm">
                        <thead class="table-secondary">
                            <tr>
                                <th>No</th>
                                <th>Barang</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $details = $groupDetail[$p->{'NOMOR PENGADAAN'}] ?? []; @endphp
                            @foreach($details as $index => $d)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $d->nama  }}</td>
                                <td>{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                <td>{{ $d->jumlah }}</td>
                                <td>{{ number_format($d->sub_total, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                            @if(empty($details))
                            <tr><td colspan="5" class="text-center text-muted">Tidak ada detail</td></tr>
                            @endif
                        </tbody>
                    </table>
                    @if(isset($groupSisa[$p->{'NOMOR PENGADAAN'}]))
                    <h6 class="mt-2">Sisa Barang:</h6>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Dipesan</th>
                                <th>Diterima</th>
                                <th>Sisa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($groupSisa[$p->{'NOMOR PENGADAAN'}] as $s)
                            @if($s->sisa > 0)
                            <tr>
                                <td>{{ $s->nama }}</td>
                                <td>{{ $s->jumlah_pesan }}</td>
                                <td>{{ $s->jumlah_terima }}</td>
                                <td><b>{{ $s->sisa }}</b></td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </td>
        </tr>
            @endforeach 
        </tbody>
    </table>   
</div>

<script>
    function toggleDetail(id) {
        const row = document.getElementById('detail' + id);
        row.classList.toggle('show');
    }
</script>

@endsection
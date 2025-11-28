@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Barang</h3>
                </div>
            </div>

            <form method="GET" action="{{ route('adminn.barang.index') }}">
                <h4>Status</h4>
                <select name="status" onchange="this.form.submit()">
                    <option value="">Aktif</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua</option>
                </select>
            </form>
        </div>

        <div class="table-box">
            <a href="{{ route('adminn.barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Barang</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barang as $b)
                    <tr>
                        <td>{{ $b->{'NOMOR BARANG'} }}</td>
                        <td>{{ $b->{'NAMA BARANG'} }}</td> 
                        <td>{{ $b->{'SATUAN'} }}</td>
                        <td>{{ $b->{'HARGA'} }}</td>
                        <td>{{ $b->{'STATUS'} == 1 ? 'Aktif' : 'Nonaktif' }}</td>

                    </tr> 
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
@endsection